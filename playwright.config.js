import { defineConfig } from '@playwright/test';

const baseURL = process.env.PLAYWRIGHT_BASE_URL ?? 'http://127.0.0.1:8000';

export default defineConfig({
    testDir: './tests/e2e',
    fullyParallel: true,
    reporter: 'list',
    use: {
        baseURL,
        trace: 'retain-on-failure',
    },
    webServer: {
        command: 'php artisan serve --host=127.0.0.1 --port=8000',
        url: `${baseURL}/up`,
        reuseExistingServer: !process.env.CI,
        timeout: 30_000,
        env: {
            APP_ENV: 'local',
            APP_URL: baseURL,
            SESSION_DRIVER: 'database',
        },
    },
});
