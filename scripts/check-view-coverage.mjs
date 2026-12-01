import { readdirSync } from 'node:fs';
import { join } from 'node:path';

function walk(directory) {
    return readdirSync(directory, { withFileTypes: true }).flatMap(
        entry => entry.isDirectory()
            ? walk(join(directory, entry.name))
            : [join(directory, entry.name)]
    );
}

const fixtures = new Set(
    readdirSync('tests/fixtures/views').map(
        name => name.replace(/\.html$/, '').replaceAll('.', '/')
    )
);

const missing = walk('resources/views').filter(name => {
    const path = name.replaceAll('\\', '/');

    return path.endsWith('.blade.php')
        && !path.includes('/components/')
        && !path.endsWith('/welcome.blade.php')
        && !fixtures.has(
            path.replace('resources/views/', '').replace('.blade.php', '')
        );
});

if (missing.length) {
    console.error('Missing view tests:', missing);
    process.exit(1);
}

console.log(`${fixtures.size} page views mapped to Blade DOM tests.`);