import fs from 'node:fs';
import path from 'node:path';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

function getEntryFiles(dir, extensions) {
    if (!fs.existsSync(dir)) {
        return [];
    }

    const files = [];

    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        const fullPath = path.join(dir, entry.name);

        if (entry.isDirectory()) {
            files.push(...getEntryFiles(fullPath, extensions));
        } else if (entry.isFile() && extensions.includes(path.extname(entry.name))) {
            files.push(fullPath.replace(/\\/g, '/'));
        }
    }

    return files;
}

const inputFiles = [
    ...getEntryFiles('resources/css', ['.css']),
    ...getEntryFiles('resources/js', ['.js']),
];

export default defineConfig({
    plugins: [
        laravel({
            input: inputFiles,
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
