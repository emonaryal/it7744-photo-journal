import { defineConfig } from 'vitest/config';

export default defineConfig({
    test: {
        environment: 'jsdom',
        include: ['tests/js/**/*.test.js'],
        coverage: {
            provider: 'v8',
            include: ['resources/js/**/*.js'],
            reporter: ['text', 'json-summary', 'html'],
            reportsDirectory: 'coverage',
        },
    },
});