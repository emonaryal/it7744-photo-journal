import { spawn, spawnSync } from 'node:child_process';
import { mkdirSync, rmSync, writeFileSync } from 'node:fs';
import { resolve } from 'node:path';

const php = process.env.PHP_BINARY || 'php';
const port = Number(process.env.E2E_PORT || 8017);

const database = resolve('storage/framework/testing/e2e.sqlite');
const publicImages = resolve('public/e2e-storage');

mkdirSync(resolve('storage/framework/testing'), { recursive: true });

rmSync(database, { force: true });
rmSync(publicImages, { recursive: true, force: true });

mkdirSync(publicImages, { recursive: true });
writeFileSync(database, '');

const env = {
    ...process.env,
    APP_ENV: 'testing',
    APP_DEBUG: 'false',
    APP_KEY: 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=',
    APP_URL: `http://127.0.0.1:${port}`,
    APP_CONFIG_CACHE: resolve('storage/framework/testing/e2e-config.php'),
    APP_ROUTES_CACHE: resolve('storage/framework/testing/e2e-routes.php'),
    DB_CONNECTION: 'sqlite',
    DB_DATABASE: database,
    DB_URL: '',
    DATABASE_URL: '',
    SESSION_DRIVER: 'database',
    CACHE_STORE: 'array',
    QUEUE_CONNECTION: 'sync',
    BCRYPT_ROUNDS: '4',
    PHOTO_STORAGE_PATH: publicImages,
    PHOTO_STORAGE_URL: `http://127.0.0.1:${port}/e2e-storage`,
};

for (const args of [
    ['scripts/make-test-images.php'],
    ['artisan', 'migrate', '--force'],
    ['artisan', 'db:seed', '--class=BrowserTestSeeder', '--force'],
]) {
    const result = spawnSync(php, args, {
        env,
        stdio: 'inherit',
        cwd: resolve('.'),
    });

    if (result.error) throw result.error;
    if (result.status !== 0) process.exit(result.status || 1);
}

const child = spawn(php, [
    '-S',
    `127.0.0.1:${port}`,
    '-t',
    resolve('public'),
    resolve(
        'vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php'
    ),
], {
    env,
    stdio: 'inherit',
    cwd: resolve('public'),
});

for (const signal of ['SIGINT', 'SIGTERM']) {
    process.on(signal, () => child.kill(signal));
}

child.on('exit', code => process.exit(code || 0));