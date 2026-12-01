import {
    beforeAll,
    afterEach,
    describe,
    it,
    expect,
    vi,
} from 'vitest';
import { readFileSync, readdirSync } from 'node:fs';
import { resolve } from 'node:path';
import Alpine from 'alpinejs';

import {
    prepareForm,
    validateForm,
    cleanText,
    filterClass,
    safeLocalUrl,
} from '../../resources/js/validation';

import { createApi, ApiError } from '../../resources/js/api';
import { authState } from '../../resources/js/auth';
import { clientForm } from '../../resources/js/forms';
import { gallery } from '../../resources/js/gallery';
import { publisher } from '../../resources/js/publisher';
import { navigation } from '../../resources/js/navigation';

let fixtureUser;

const mockRequest = vi.fn(async url =>
    url === '/api/session'
        ? { user: fixtureUser }
        : url === '/api/token'
            ? { token: 'test-token' }
            : {
                data: [],
                meta: {
                    current_page: 1,
                    last_page: 1,
                    total: 0,
                },
            }
);

beforeAll(() => {
    Alpine.data('clientForm', clientForm);
    Alpine.data('navigation', navigation);

    Alpine.data('gallery', (endpoint, privateGallery) =>
        gallery(endpoint, privateGallery, mockRequest)
    );

    Alpine.data('publisher', () => publisher(mockRequest));
});

afterEach(() => {
    Alpine.destroyTree(document.body);
    document.body.innerHTML = '';
});

function makeForm(html, kind = '') {
    document.body.innerHTML = `<form data-kind="${kind}">${html}</form>`;
    return document.querySelector('form');
}

it('sanitizes public text and preserves password whitespace', () => {
    const form = makeForm(`
        <input name="title" value=" <b>Hello</b>  world ">
        <input name="username" value=" EMON_TEST ">
        <input name="password" value=" Keep spaces ">
    `);

    const data = prepareForm(form);

    expect(data.get('title')).toBe('Hello world');
    expect(data.get('username')).toBe('emon_test');
    expect(data.get('password')).toBe(' Keep spaces ');
    expect(cleanText('a\r\nb\x00', true)).toBe('a\nb');
});

it('checks required fields, lengths, email and password confirmation', () => {
    const form = makeForm(`
        <input name="title" required>
        <input name="username" minlength="3" value="a">
        <input name="email" value="invalid">
        <input name="password" value="password123">
        <input name="password_confirmation" value="different">
    `);

    const errors = validateForm(form, new FormData(form));

    expect(Object.keys(errors)).toEqual(expect.arrayContaining([
        'title', 'username', 'email', 'password_confirmation',
    ]));
});

it('checks password bytes, profile current password and roles', () => {
    const form = makeForm(`
        <input name="password">
        <input name="password_confirmation">
        <input name="current_password">
        <select name="is_admin"><option value="root">Root</option></select>
    `, 'profile');

    const data = new FormData(form);
    data.set('password', 'é'.repeat(37));

    const errors = validateForm(form, data);

    expect(errors.password).toContain('72 bytes');
    expect(errors.current_password).toBeTruthy();
    expect(errors.is_admin).toBeTruthy();
});

it('rejects missing, disallowed and oversized files', () => {
    const form = makeForm(`
        <input type="file" name="image" required>
        <select name="filter"><option value="bad">Bad</option></select>
    `);

    const data = new FormData(form);

    expect(validateForm(form, data).image).toBeTruthy();
    expect(validateForm(form, data).filter).toBeTruthy();

    data.set('image', new File(['x'], 'bad.php', {
        type: 'application/x-php',
    }));

    expect(validateForm(form, data).image).toContain('JPEG');

    data.set('image', new File(
        [new Uint8Array(2097153)],
        'large.png',
        { type: 'image/png' }
    ));

    expect(validateForm(form, data).image).toContain('2 MB');

    data.set('image', new File(['x'], 'photo.png', {
        type: 'image/png',
    }));
    data.set('filter', 'none');

    expect(validateForm(form, data)).toEqual({});
});

it('allowlists filters and refuses unsafe links', () => {
    expect(filterClass('sepia')).toBe('photo-sepia');
    expect(filterClass('bad')).toBe('photo-original');
    expect(safeLocalUrl('/posts/1')).toContain('/posts/1');
    expect(safeLocalUrl('javascript:alert(1)')).toBe('#');
    expect(safeLocalUrl('https://other.example/photo')).toBe('#');
});

it('uses XHR, CSRF and bearer headers', async () => {
    document.head.innerHTML =
        '<meta name="csrf-token" content="csrf-test">';

    const client = {
        request: vi.fn().mockResolvedValue({ data: { ok: true } }),
    };

    await createApi(client)('/api/posts', {
        method: 'POST',
        data: new FormData(),
        headers: { Authorization: 'Bearer credential' },
    });

    const config = client.request.mock.calls[0][0];

    expect(config.adapter).toBe('xhr');
    expect(config.withCredentials).toBe(true);
    expect(config.headers['X-CSRF-TOKEN']).toBe('csrf-test');
    expect(config.headers.Authorization).toBe('Bearer credential');
    expect(config.headers['Content-Type']).toBeUndefined();
});

it('converts API validation and network failures', async () => {
    const client = {
        request: vi.fn().mockRejectedValue({
            response: {
                status: 422,
                data: {
                    message: 'Invalid',
                    errors: { title: ['Required'] },
                },
            },
        }),
    };

    await expect(createApi(client)('/api/posts')).rejects.toMatchObject({
        status: 422,
        errors: { title: 'Required' },
    });

    client.request.mockRejectedValue(new Error('offline'));

    await expect(createApi(client)('/api/posts'))
        .rejects.toBeInstanceOf(ApiError);
});

it('checks login state and caches credentials only in memory', async () => {
    const request = vi.fn()
        .mockResolvedValueOnce({ user: { id: 1 } })
        .mockResolvedValueOnce({ token: 'secret' })
        .mockResolvedValueOnce({ user: null });

    const auth = authState(null, request);

    await auth.init();

    expect(await auth.getToken()).toBe('secret');
    expect(await auth.getToken()).toBe('secret');
    expect(request).toHaveBeenCalledTimes(2);

    await auth.invalidate(new ApiError('expired', 419));

    expect(auth.user).toBeNull();
    expect(auth.token).toBeNull();

    await expect(auth.getToken()).rejects.toMatchObject({ status: 401 });
});

it('keeps login state when only the bearer token expires', async () => {
    const auth = authState(
        { id: 1 },
        vi.fn().mockResolvedValue({ user: { id: 1 } })
    );

    auth.token = 'expired';

    await auth.invalidate(new ApiError('expired', 401));

    expect(auth.user.id).toBe(1);
    expect(auth.token).toBeNull();
});

it.each([
    ['/api/posts', false],
    ['/api/users/2/posts', false],
    ['/api/me/posts', true],
])('loads success, empty and error states for %s', async (endpoint, privateGallery) => {
    const request = vi.fn().mockResolvedValue({
        data: [{ id: 1 }],
        meta: { total: 8, current_page: 2, last_page: 2 },
    });

    const state = gallery(endpoint, privateGallery, request);

    state.$store = {
        auth: {
            getToken: vi.fn().mockResolvedValue('credential'),
            invalidate: vi.fn(),
        },
    };

    await state.load(2);

    expect(state.total).toBe(8);
    expect(state.page).toBe(2);
    expect(state.loading).toBe(false);

    expect(request.mock.calls[0][1].headers).toEqual(
        privateGallery ? { Authorization: 'Bearer credential' } : {}
    );

    request.mockResolvedValue({
        data: [],
        meta: { total: 0, current_page: 1, last_page: 1 },
    });

    await state.init();
    expect(state.photos).toEqual([]);

    request.mockRejectedValue(new ApiError('Failed', 401));
    await state.load();

    expect(state.error).toBe('Failed');
    expect(state.$store.auth.invalidate).toHaveBeenCalled();
});

it('prevents invalid and duplicate normal form submissions', () => {
    const form = makeForm('<input name="title" required>');
    const state = clientForm();

    const event = { target: form, preventDefault: vi.fn() };

    state.submit(event);
    expect(event.preventDefault).toHaveBeenCalled();

    form.elements.title.value = 'Valid';
    state.submit(event);
    expect(state.busy).toBe(true);

    event.preventDefault.mockClear();
    state.submit(event);

    expect(event.preventDefault).toHaveBeenCalled();
});

it('publishes with credentials and dispatches a gallery refresh', async () => {
    const form = makeForm(`
        <input name="title" value="Photo" required>
        <textarea name="body" required>Story</textarea>
        <input name="submission_key" value="old-key">
        <select name="filter"><option value="none">Original</option></select>
    `);

    const request = vi.fn().mockResolvedValue({ data: { id: 1 } });
    const state = publisher(request);

    state.$store = {
        auth: {
            getToken: vi.fn().mockResolvedValue('token'),
            invalidate: vi.fn(),
        },
    };
    state.$dispatch = vi.fn();

    await state.publish(form);

    expect(request.mock.calls[0][1].headers.Authorization)
        .toBe('Bearer token');

    expect(state.$dispatch).toHaveBeenCalledWith('photo-published');
    expect(state.busy).toBe(false);
    expect(form.elements.submission_key.value).not.toBe('old-key');
});

it('preserves failed uploads and blocks duplicate pending requests', async () => {
    const form = makeForm(`
        <input name="title" value="Photo" required>
        <textarea name="body" required>Story</textarea>
        <input name="submission_key" value="same-key">
    `);

    const request = vi.fn().mockRejectedValue(
        new ApiError('Bad photo', 422, { image: ['Invalid image'] })
    );

    const state = publisher(request);

    state.$store = {
        auth: {
            getToken: vi.fn().mockResolvedValue('token'),
            invalidate: vi.fn(),
        },
    };
    state.$dispatch = vi.fn();

    state.busy = true;
    await state.publish(form);
    expect(request).not.toHaveBeenCalled();

    state.busy = false;
    await state.publish(form);

    expect(state.errors.image).toBe('Invalid image');
    expect(form.elements.submission_key.value).toBe('same-key');
});

it('opens and closes the account menu', () => {
    const state = navigation();

    state.toggle();
    expect(state.open).toBe(true);

    state.close();
    expect(state.open).toBe(false);
});

const fixtures = readdirSync(
    resolve('tests/fixtures/views')
).filter(name => name.endsWith('.html'));

describe('every actual Blade page', () => {
    for (const name of fixtures) {
        it(`${name}: mounts forms, navigation and feedback`, async () => {
            const html = readFileSync(
                resolve('tests/fixtures/views', name),
                'utf8'
            );

            const parsed = new DOMParser().parseFromString(html, 'text/html');
            document.body.innerHTML = parsed.body.innerHTML;

            fixtureUser = JSON.parse(
                document.getElementById('initial-user').textContent
            );

            Alpine.store('auth', authState(fixtureUser, mockRequest));
            Alpine.initTree(document.body);

            await Alpine.nextTick();
            await new Promise(resolve => setTimeout(resolve, 10));

            expect(document.querySelector('h1')).not.toBeNull();
            expect(document.querySelector('[x-html]')).toBeNull();

            for (const form of document.querySelectorAll('form')) {
                expect(form.querySelector('[name="_token"]')).not.toBeNull();

                const state = Alpine.$data(form);

                if (form.querySelector('[name="title"]')) {
                    form.elements.title.value = '';

                    if (state.publish) {
                        await state.publish(form);
                    } else {
                        state.submit({
                            target: form,
                            preventDefault: vi.fn(),
                        });
                    }

                    await Alpine.nextTick();

                    expect(state.errors.title).toBeTruthy();
                    expect(
                        form.querySelector('[role="alert"]').textContent
                    ).toContain('required');
                } else {
                    const field = form.querySelector(
                        '[name="username"], [name="login"]'
                    );

                    if (field) {
                        field.value = '';

                        state.submit({
                            target: form,
                            preventDefault: vi.fn(),
                        });

                        expect(state.errors[field.name]).toBeTruthy();
                    }
                }
            }

            const menu = document.querySelector(
                '[aria-controls="account-menu-items"]'
            );

            menu.click();
            await Alpine.nextTick();

            expect(menu.getAttribute('aria-expanded')).toBe('true');
        });
    }
});