import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import vue from "@vitejs/plugin-vue";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/app.js", // your normal livewire/ui stuff
                "resources/js/frontend.js", // lightweight public/marketing entry
                "resources/js/pos-app.js", // POS entry
                "resources/css/geni-animation.css",
                "resources/js/animations/scroll-controller.js",
                "resources/css/dining-experience.css",
                "resources/js/animations/dining-experience.js",
            ],
            refresh: true,
        }),
        vue(),
    ],
    build: {
        assetsDir: "bundles",
        emptyOutDir: false,
    },
});
