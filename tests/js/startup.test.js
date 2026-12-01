import { afterEach, expect, it, vi } from 'vitest';

const alpine = vi.hoisted(() => ({
    store: vi.fn(),
    data: vi.fn(),
    start: vi.fn(),
}));

vi.mock('alpinejs', () => ({ default: alpine }));

afterEach(() => {
    vi.restoreAllMocks();
    vi.unstubAllGlobals();
    document.body.innerHTML = '';
});

it('registers components and checks login state when returning', async () => {
    document.body.innerHTML = `
        <script id="initial-user" type="application/json">
            {"id":1,"username":"test_member"}
        </script>
    `;

    const auth = { refresh: vi.fn() };
    const windowEvents = new Map();
    const documentEvents = new Map();

    alpine.store.mockImplementation((name, value) => value ?? auth);

    vi.spyOn(window, 'addEventListener').mockImplementation(
        (name, callback) => windowEvents.set(name, callback)
    );

    vi.spyOn(document, 'addEventListener').mockImplementation(
        (name, callback) => documentEvents.set(name, callback)
    );

    await import('../../resources/js/app');

    expect(alpine.start).toHaveBeenCalledOnce();
    expect(alpine.store.mock.calls[0][0]).toBe('auth');

    expect(
        alpine.store.mock.calls[0][1].user.username
    ).toBe('test_member');

    const components = new Map(alpine.data.mock.calls);

    expect(components.get('clientForm')()).toHaveProperty('submit');
    expect(components.get('navigation')()).toHaveProperty('toggle');
    expect(components.get('publisher')()).toHaveProperty('publish');

    expect(
        components.get('gallery')('/api/posts')
    ).toHaveProperty('load');

    expect(
        components.get('gallery')('/api/me/posts', true)
    ).toHaveProperty('load');

    const visibility = vi.spyOn(
        document,
        'visibilityState',
        'get'
    );

    visibility.mockReturnValue('hidden');
    documentEvents.get('visibilitychange')();

    expect(auth.refresh).not.toHaveBeenCalled();

    visibility.mockReturnValue('visible');
    documentEvents.get('visibilitychange')();

    expect(auth.refresh).toHaveBeenCalledOnce();

    const reload = vi.fn();

    vi.stubGlobal('window', {
        location: { reload },
    });

    windowEvents.get('pageshow')({ persisted: false });
    expect(reload).not.toHaveBeenCalled();

    windowEvents.get('pageshow')({ persisted: true });
    expect(reload).toHaveBeenCalledOnce();
});