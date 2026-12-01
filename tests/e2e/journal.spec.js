import { test, expect } from '@playwright/test';
import { resolve } from 'node:path';

const photo = resolve('tests/fixtures/photo.png');
const replacement = resolve('tests/fixtures/replacement.png');

async function login(page, username = 'browser_owner', password = 'TestPass123!') {
    await page.goto('/login');

    await page.getByLabel('Username or email').fill(username);
    await page.getByLabel('Password', { exact: true }).fill(password);

    await page.getByRole('button', {
        name: 'Log in',
        exact: true,
    }).click();

    await page.waitForURL('**/dashboard');
}

async function logout(page) {
    await page.locator(
        'button[aria-controls="account-menu-items"]'
    ).click();

    await page.getByRole('button', {
        name: 'Log out',
        exact: true,
    }).click();

    await page.waitForURL('/');
}

test('registration, login feedback, remember me and logout', async ({
    page,
    context,
}) => {
    const username = 'registered_'+Date.now();

    await page.goto('/register');

    await page.getByRole('button', {
        name: 'Create account',
        exact: true,
    }).click();

    await expect(
        page.getByRole('alert').filter({ hasText: 'required' })
    ).toBeVisible();

    await page.getByLabel('Username', { exact: true }).fill(username);
    await page.getByLabel('Email address').fill(username+'@example.test');
    await page.getByLabel('Password', { exact: true }).fill('TestPass123!');
    await page.getByLabel('Confirm password').fill('TestPass123!');

    await page.getByRole('button', {
        name: 'Create account',
        exact: true,
    }).click();

    await page.waitForURL('**/login');

    await page.getByLabel('Username or email').fill(username);
    await page.getByLabel('Password', { exact: true }).fill('wrong');

    await page.getByRole('button', {
        name: 'Log in',
        exact: true,
    }).click();

    await expect(
        page.getByRole('alert').filter({ hasText: 'incorrect' })
    ).toBeVisible();

    await page.getByLabel('Password', { exact: true }).fill('TestPass123!');
    await page.getByLabel('Remember me').check();

    await page.getByRole('button', {
        name: 'Log in',
        exact: true,
    }).click();

    await page.waitForURL('**/dashboard');

    const remembered = (await context.cookies()).filter(
        cookie => cookie.name.startsWith('remember_')
    );

    expect(remembered.length).toBeGreaterThan(0);

    await context.clearCookies();
    await context.addCookies(remembered);

    await page.goto('/dashboard');

    await expect(page.getByRole('heading', {
        name: 'Welcome, '+username,
    })).toBeVisible();

    await logout(page);
    await page.goto('/dashboard');

    await expect(page).toHaveURL(/\/login$/);
});

test('latest, author and own image galleries', async ({ page }) => {
    await page.goto('/');

    const latest = page.getByRole('region', {
        name: 'Latest Images',
        exact: true,
    });

    await expect(latest.locator('article')).toHaveCount(6);

    await expect.poll(
        () => latest.locator('img').first().evaluate(
            image => image.naturalWidth
        )
    ).toBeGreaterThan(0);

    await latest.getByRole('button', { name: 'Next photos' }).click();

    await expect(latest.getByText('Page 2 of 3')).toBeVisible();

    await latest.locator('article').first().getByRole('link', {
        name: /^browser_(owner|other)$/,
    }).click();

    await expect(page.getByRole('region', {
        name: /Images by browser_/,
    }).locator('article')).toHaveCount(6);

    await login(page);

    const own = page.getByRole('region', {
        name: 'My Images',
        exact: true,
    });

    await expect(own.locator('article')).toHaveCount(6);
    await expect(own.locator('article').first()).toContainText('browser_owner');

    await logout(page);
    await login(page, 'browser_empty');

    await expect(page.getByRole('region', {
        name: 'My Images',
        exact: true,
    }).getByText('No photos have been published here yet.')).toBeVisible();
});

test('XHR publish, refresh, edit, replace, cancel and delete', async ({ page }) => {
    await login(page);

    const title = 'Published '+Date.now();
    const form = page.locator('form[data-kind="post"]');

    await form.getByLabel('Title', { exact: true }).fill(title);
    await form.getByLabel('Description').fill('A browser test story.');
    await form.getByLabel('Photo', { exact: true }).setInputFiles(photo);
    await form.getByLabel('Photo filter').selectOption('sepia');

    const pending = page.waitForRequest(request =>
        request.url().endsWith('/api/posts')
        && request.method() === 'POST'
    );

    await form.getByRole('button', {
        name: 'Publish photo',
        exact: true,
    }).click();

    const request = await pending;

    expect(request.headers().authorization).toMatch(/^Bearer \d+\|/);
    expect(request.headers()['x-csrf-token']).toBeTruthy();

    await expect(page).toHaveURL(/\/dashboard$/);

    const own = page.getByRole('region', {
        name: 'My Images',
        exact: true,
    });

    const heading = own.getByRole('heading', {
        name: title,
        exact: true,
    });

    await expect(heading).toBeVisible();
    await heading.getByRole('link').click();

    await page.getByRole('link', { name: 'Edit post', exact: true }).click();

    await page.getByLabel('Replacement photo (optional)')
        .setInputFiles(replacement);

    await page.getByLabel('Photo filter').selectOption('grayscale');

    await page.getByRole('button', {
        name: 'Save changes',
        exact: true,
    }).click();

    await page.getByRole('link', { name: 'Delete post', exact: true }).click();
    await page.getByRole('link', { name: 'Cancel', exact: true }).click();

    await expect(page.getByRole('heading', {
        name: title,
        exact: true,
    })).toBeVisible();

    await page.getByRole('link', { name: 'Delete post', exact: true }).click();

    await page.getByRole('button', {
        name: 'Yes, delete this post',
    }).click();

    await expect(page.getByRole('status').filter({
        hasText: 'deleted successfully',
    })).toBeVisible();
});

test('real HTTP checks CSRF and bearer protection', async ({ page }) => {
    await page.goto('/login');

    const missingCsrf = await page.request.post('/login', {
        form: {
            login: 'browser_owner',
            password: 'TestPass123!',
        },
        headers: { Accept: 'application/json' },
    });

    expect(missingCsrf.status()).toBe(419);

    await login(page);

    const csrf = await page.locator(
        'meta[name="csrf-token"]'
    ).getAttribute('content');

    const noBearer = await page.request.get('/api/me/posts', {
        headers: { Accept: 'application/json' },
    });

    expect(noBearer.status()).toBe(401);

    const wrongBearer = await page.request.get('/api/me/posts', {
        headers: {
            Accept: 'application/json',
            Authorization: 'Bearer invalid',
        },
    });

    expect(wrongBearer.status()).toBe(401);

    const wrongCsrf = await page.request.post('/api/token', {
        headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': 'altered',
        },
    });

    expect(wrongCsrf.status()).toBe(419);

    const valid = await page.request.post('/api/token', {
        headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrf,
        },
    });

    expect(valid.status()).toBe(200);
});

test('member cannot access administrator or another author editor', async ({ page }) => {
    await login(page);

    const response = await page.request.get('/api/posts');
    const result = await response.json();

    const other = result.data.find(
        item => item.user.username === 'browser_other'
    );

    expect((await page.goto(other.edit_url)).status()).toBe(403);
    expect((await page.goto('/admin')).status()).toBe(403);
    expect((await page.goto('/admin/users')).status()).toBe(403);
});

test('profile editing and password validation', async ({ page }) => {
    await login(page, 'browser_empty');
    await page.goto('/profile');

    await page.getByLabel('Email address').fill('changed@example.test');
    await page.getByRole('button', { name: 'Save profile' }).click();

    await expect(page.getByRole('status').filter({
        hasText: 'profile was updated',
    })).toBeVisible();

    await page.getByLabel('New password', { exact: true }).fill('ChangedPass123!');
    await page.getByLabel('Confirm new password').fill('ChangedPass123!');

    await page.getByRole('button', { name: 'Save profile' }).click();

    await expect(page.getByRole('alert').filter({
        hasText: 'current password',
    })).toBeVisible();
});

test('administrator user and photo CRUD', async ({ page }) => {
    await login(page, 'admin', 'admin');

    await page.goto('/admin/users/create');

    await page.getByLabel('Username', { exact: true }).fill('admin_created');
    await page.getByLabel('Email address').fill('created@example.test');
    await page.getByLabel('Password', { exact: true }).fill('TestPass123!');
    await page.getByLabel('Confirm password').fill('TestPass123!');

    await page.getByRole('button', {
        name: 'Create user',
        exact: true,
    }).click();

    const userRow = page.getByRole('row').filter({
        has: page.getByRole('rowheader', {
            name: 'admin_created',
            exact: true,
        }),
    });

    await userRow.getByRole('link', { name: 'View', exact: true }).click();
    await page.getByRole('link', { name: 'Edit user', exact: true }).click();

    await page.getByLabel('Email address').fill('edited@example.test');
    await page.getByRole('button', { name: 'Save user', exact: true }).click();

    await expect(page.getByText(
        'edited@example.test',
        { exact: true }
    )).toBeVisible();

    await page.goto('/admin/users');

    await page.getByRole('row').filter({
        has: page.getByRole('rowheader', {
            name: 'admin_created',
            exact: true,
        }),
    }).getByRole('link', { name: 'Delete', exact: true }).click();

    await page.getByRole('button', {
        name: 'Yes, delete this user',
    }).click();

    await expect(page.getByRole('status')).toContainText('user was deleted');

    await page.goto('/admin/posts/create');

    await page.getByLabel('Title', { exact: true }).fill('Admin photo');
    await page.getByLabel('Description').fill('Created by admin.');
    await page.getByLabel('Photo', { exact: true }).setInputFiles(photo);

    await page.getByRole('button', {
        name: 'Publish photo',
        exact: true,
    }).click();

    await page.getByRole('row').filter({
        has: page.getByRole('rowheader', {
            name: 'Admin photo',
            exact: true,
        }),
    }).getByRole('link', { name: 'Edit', exact: true }).click();

    await page.getByLabel('Title', { exact: true }).fill('Admin photo edited');

    await page.getByRole('button', {
        name: 'Save changes',
        exact: true,
    }).click();

    await page.getByRole('row').filter({
        has: page.getByRole('rowheader', {
            name: 'Admin photo edited',
            exact: true,
        }),
    }).getByRole('link', { name: 'Delete', exact: true }).click();

    await page.getByRole('button', {
        name: 'Yes, delete this photo post',
    }).click();

    await expect(page.getByRole('status')).toContainText(
        'photo post was deleted'
    );
});

test('mobile layout and account dropdown', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await login(page);

    await page.getByRole('button', {
        name: 'browser_owner',
        exact: true,
    }).click();

    await expect(page.getByRole('link', {
        name: 'Edit profile',
    })).toBeVisible();

    await page.keyboard.press('Escape');

    await expect(page.getByRole('link', {
        name: 'Edit profile',
    })).toBeHidden();

    expect(await page.evaluate(
        () => document.documentElement.scrollWidth <= window.innerWidth
    )).toBe(true);
});