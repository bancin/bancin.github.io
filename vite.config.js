import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

/**
 * Vite Configuration untuk Education CMS
 * 
 * Konfigurasi build tool untuk asset compilation
 * dengan support untuk TailwindCSS dan Alpine.js
 */
export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/admin.css',
                'resources/js/admin.js'
            ],
            refresh: true,
        }),
    ],
    
    // Development server configuration
    server: {
        host: '0.0.0.0',
        port: 5173,
        hmr: {
            host: 'localhost',
        },
    },
    
    // Build configuration
    build: {
        outDir: 'public/build',
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            output: {
                manualChunks: {
                    // Vendor chunks untuk better caching
                    vendor: ['alpinejs', 'axios'],
                    charts: ['chart.js'],
                    editor: ['marked', 'highlight.js', 'prismjs'],
                },
            },
        },
        // Optimize untuk production
        minify: 'terser',
        terserOptions: {
            compress: {
                drop_console: true,
                drop_debugger: true,
            },
        },
    },
    
    // CSS configuration
    css: {
        postcss: {
            plugins: [
                require('tailwindcss'),
                require('autoprefixer'),
            ],
        },
    },
    
    // Resolve configuration
    resolve: {
        alias: {
            '@': '/resources/js',
            '~': '/resources',
        },
    },
    
    // Define global constants
    define: {
        __APP_VERSION__: JSON.stringify(process.env.npm_package_version),
    },
    
    // Optimization
    optimizeDeps: {
        include: [
            'alpinejs',
            'axios',
            'chart.js',
            'highlight.js',
            'marked',
            'prismjs',
        ],
    },
});
