import { defineConfig } from "vite";
import path from "path";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";

export default defineConfig({
    resolve: {
        alias: {
            "@resources": path.resolve(__dirname, "resources"),
        },
    },
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/app.js",
                "resources/js/login.js",
                "resources/js/forgot.js",
                "resources/js/reset.js",
            ],
            refresh: true,
        }),
        vue(),
    ],
    server: {
        host: "0.0.0.0", // Listen on all network interfaces
        port: 5173,
        strictPort: true,
        cors: true, // Allow CORS from any origin
        hmr: {
            host: "40.0.15.76", // HMR websocket host for hot reload
        },
    },
    build: {
        minify: "esbuild",
        // Code splitting configuration
        rollupOptions: {
            output: {
                // Manual chunk splitting for better caching
                manualChunks: {
                    // Vendor chunks
                    "vue-vendor": ["vue", "vue-router", "pinia"],
                    "adminlte-vendor": ["admin-lte"],
                },
                // Optimize chunk file names
                chunkFileNames: "js/[name]-[hash].js",
                entryFileNames: "js/[name]-[hash].js",
                assetFileNames: "assets/[name]-[hash].[ext]",
            },
        },
        // Increase chunk size warning limit
        chunkSizeWarningLimit: 1000,
        // Enable source maps in production (optional, can be disabled for smaller builds)
        sourcemap: false,
    },
    // Optimize dependencies
    optimizeDeps: {
        include: ["vue", "vue-router", "pinia", "axios"],
    },
});
