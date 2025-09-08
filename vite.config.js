import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: true,
        }),
        tailwindcss({
            // tailwind.config.js
            content: [
                "./resources/**/*.blade.php",
                "./resources/**/*.js",
                "./resources/**/*.vue",
            ],
            safelist: [
                // backgrounds
                "bg-gradient-to-br",
                "from-[#facc15]",
                "via-[#ef4444]",
                "to-[#ea580c]",
                "from-[#dc2626]",
                "to-[#166534]",
                "from-[#22c55e]",
                "to-[#0d9488]",
                "bg-[#1f2937]",
                "bg-[#ffffff]",

                // borders
                "border-[#fde68a]",
                "border-[#ffffff]",
                "border-[#facc15]",
                "border-[#6b7280]",
                "border-[#1f2937]",

                // text
                "text-[#ffffff]",
                "text-[#fef3c7]",
                "text-[#e5e7eb]",
                "text-[#facc15]",
                "text-[#d1d5db]",
                "text-[#000000]",
                "text-[#374151]",
            ],
            theme: {
                extend: {},
            },
            plugins: [],
        }),
    ],
});
