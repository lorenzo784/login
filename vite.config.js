import { defineConfig } from "vite"
import laravel from "laravel-vite-plugin"
import react from "@vitejs/plugin-react"

export default defineConfig({
    plugins: [
        react(),
        laravel({
            input: ["resources/css/app.css", "resources/js/app.jsx"],
            refresh: true,
            // Opcional: usar rutas relativas
            // Esto hace que los assets sigan el protocolo de la página (https)
            buildDirectory: "build",
        }),
    ],
    base: "/build/", // <<-- Esto es clave para evitar Mixed Content
})
