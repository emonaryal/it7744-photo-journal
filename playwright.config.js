import { defineConfig, devices } from '@playwright/test';

const port = Number(process.env.E2E_PORT || 8017);

export default defineConfig({
    testDir: './tests/e2e',
    fullyParallel: false,
    workers: 1,
    timeout: 30000,
    expect: { timeout: 10000 },
    reporter: [
        ['list'],
        ['html', { open: 'never' }],
    ],
    use: {
        baseURL: `http://127.0.0.1:${port}`,
        trace: 'retain-on-failure',
        screenshot: 'only-on-failure',
    },
    projects: [
        {
            name: 'chromium',
            use: { ...devices['Desktop Chrome'] },
        },
    ],
    webServer: {
        command: 'node scripts/e2e-server.mjs',
        url: `http://127.0.0.1:${port}/up`,
        reuseExistingServer: false,
        timeout: 60000,
    },
});