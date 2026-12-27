const STORAGE_KEY = 'beintern-theme';

const systemPreference = window.matchMedia(
    '(prefers-color-scheme: dark)'
);

function getStoredTheme() {
    try {
        const theme = localStorage.getItem(STORAGE_KEY);

        return ['light', 'dark'].includes(theme)
            ? theme
            : null;
    } catch {
        return null;
    }
}

function setTheme(theme) {
    document.documentElement.setAttribute(
        'data-bs-theme',
        theme
    );

    document.querySelectorAll('[data-theme-toggle]')
        .forEach(button => {

            const icon = button.querySelector('[data-theme-icon]');
            const isDark = theme === 'dark';

            const label = isDark
                ? 'Activar tema claro'
                : 'Activar tema escuro';

            if (icon) {
                icon.className = isDark
                    ? 'bi bi-sun'
                    : 'bi bi-moon-stars';
            }

            button.setAttribute('aria-label', label);
            button.setAttribute('title', label);
        });
}

function initializeTheme() {

    setTheme(
        getStoredTheme()
        || (systemPreference.matches ? 'dark' : 'light')
    );

    document.querySelectorAll('[data-theme-toggle]')
        .forEach(button => {

            button.addEventListener('click', () => {

                const currentTheme =
                    document.documentElement.getAttribute(
                        'data-bs-theme'
                    );

                const theme = currentTheme === 'dark'
                    ? 'light'
                    : 'dark';

                try {
                    localStorage.setItem(STORAGE_KEY, theme);
                } catch {
                    // A alternância continua funcional.
                }

                setTheme(theme);
            });
        });
}

systemPreference.addEventListener('change', () => {
    if (!getStoredTheme()) {
        setTheme(systemPreference.matches ? 'dark' : 'light');
    }
});

if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        initializeTheme,
        { once: true }
    );
} else {
    initializeTheme();
}
