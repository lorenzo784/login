import daisyui from "daisyui"
import themes from "daisyui/src/theming/themes"

export default {
    content: ["./resources/**/*.{blade.php,js,jsx,ts,tsx,vue}"],

    plugins: [daisyui],
    daisyui: {
        themes: [
            {
                light: {
                    ...themes["light"],
                    primary: "#3b7ac2", // Color barra e iconos
                    secondary: "#3493ff", // Botones
                    accent: "#7fa5d1", // Titulo de Cursos, tarjetas
                    neutral: "#ffffff", // Blanco Forzado
                    info: "#2094f3", // información
                    success: "#009485", // éxito
                    warning: "#ff9900", // advertencias
                    error: "#ff5724", // errores
                },

                dark: {
                    ...themes["dark"],
                    primary: "#3b7ac2",
                    secondary: "#3493ff",
                    accent: "#7fa5d1",
                    neutral: "#ffffff",
                    info: "#66c6ff",
                    success: "#36d399",
                    warning: "#fbbd23",
                    error: "#f87272",
                },
            },
        ],
    },

    darkMode: ["selector", '[data-theme="dark"]'],
}
