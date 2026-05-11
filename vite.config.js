import { defineConfig } from 'vite';

export default defineConfig({
    root: 'resources',
    build: {
        outDir: '../public/assets',
        emptyOutDir: true,
        rollupOptions: {
            input: '/js/app.js',
            output: {
                entryFileNames: 'app.js',
                assetFileNames: 'app.css'
            }
        }
    }
});