import { defineConfig } from 'vite';
import path from 'path';
import tailwindcss from '@tailwindcss/postcss';

export default defineConfig({
    plugins: [],
    css: {
        postcss: {
            plugins: [
                tailwindcss,
            ],
        },
    },
    build: {
        lib: {
            entry: path.resolve(__dirname, 'resources/js/index.js'),
            name: 'FilamentMenuManager',
            fileName: 'filament-menu-manager',
            formats: ['es'],
        },
        outDir: 'resources/dist',
        emptyOutDir: true,
        rollupOptions: {
            output: {
                assetFileNames: 'filament-menu-manager.[ext]',
            },
        },
    },
    publicDir: false,
});