import { createContext, useState, useEffect } from "react"

const ThemeContext = createContext()

function ThemeProvider({ children }) {
    const [theme, setTheme] = useState(localStorage.getItem("theme") || null)

    useEffect(() => {
        if (theme) {
            document.documentElement.setAttribute("data-theme", theme)
            localStorage.setItem("theme", theme)
        }
    }, [theme])

    return (
        <ThemeContext.Provider value={{ theme, setTheme }}>
            {children}
        </ThemeContext.Provider>
    )
}

export { ThemeContext, ThemeProvider }