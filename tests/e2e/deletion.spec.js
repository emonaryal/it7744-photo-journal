import { test, expect } from '@playwright/test';
import { readFileSync } from 'node:fs';
import { resolve } from 'node:path';
import { randomUUID } from 'node:crypto';

test('confirmed deletion uses XHR and refreshes My Images without navigation', async ({ page }) => {
    await page.goto('/login');

    await page.getByLabel('Username or email').fill('browser_owner');

    await page.getByLabel('Password', {
        exact: true,
    }).fill('TestPass123!');

    await page.getByRole('button', {
        name: 'Log in',
        exact: true,
    }).click();

    await page.waitForURL('**/dashboard');

    const csrf = await page.locator(
        'meta[name="csrf-token"]'
    ).getAttribute('content');

    const tokenResponse = await page.request.post('/api/token', {
        headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrf,
        },
    });

    expect(tokenResponse.status()).toBe(200);

    const { token } = await tokenResponse.json();

    const created = await page.request.post('/api/posts', {
        headers: {
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrf,
            Authorization: `Bearer ${token}`,
        },
        multipart: {
            title: 'XHR deletion proof',
            body: 'A disposable post for the asynchronous deletion test.',
            filter: 'none',
            submission_key: randomUUID(),
            image: {
                name: 'deletion-proof.png',
                mimeType: 'image/png',
                buffer: readFileSync(resolve('tests/fixtures/photo.png')),
            },
        },
    });

    expect(created.status()).toBe(201);

    const { data: post } = await created.json();

    expect((await page.goto(post.delete_url)).status()).toBe(200);

    const confirmationUrl = page.url();
    let navigations = 0;

    page.on('framenavigated', frame => {
        if (frame === page.mainFrame()) navigations += 1;
    });

    const matchesDeletion = request =>
        request.method() === 'DELETE'
        && new URL(request.url()).pathname === `/api/posts/${post.id}`;

    const sent = page.waitForRequest(matchesDeletion);

    const received = page.waitForResponse(response =>
        matchesDeletion(response.request())
    );

    await page.getByRole('button', {
        name: 'Yes, delete this post',
    }).click();

    const request = await sent;

    expect(request.resourceType()).toBe('xhr');

    expect(request.headers().authorization).toMatch(/^Bearer \d+\|/);

    expect(request.headers()['x-csrf-token']).toBeTruthy();

    expect((await received).status()).toBe(200);

    await expect(page.getByRole('status').filter({
        hasText: 'The post was deleted successfully.',
    })).toBeVisible();

    const gallery = page.getByRole('region', {
        name: 'My Images',
        exact: true,
    });

    await expect(gallery.locator('article')).toHaveCount(6);

    await expect(gallery.getByRole('heading', {
        name: post.title,
        exact: true,
    })).toHaveCount(0);

    await expect(page).toHaveURL(confirmationUrl);

    expect(navigations).toBe(0);

    expect(
        (await page.request.get(`/api/posts/${post.id}`)).status()
    ).toBe(404);
});