(() => {
    const themeKey = 'ebook-it-theme';
    const languageKey = 'ebook-it-language';
    const root = document.documentElement;
    const storedTheme = localStorage.getItem(themeKey);
    const storedLanguage = localStorage.getItem(languageKey);

    let theme = ['light', 'dark'].includes(storedTheme)
        ? storedTheme
        : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    let language = storedLanguage === 'en' ? 'en' : 'id';

    const updateTheme = () => {
        root.dataset.theme = theme;

        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            const nextTheme = theme === 'dark' ? 'light' : 'dark';
            const label = language === 'en'
                ? `Switch to ${nextTheme} mode`
                : `Aktifkan mode ${nextTheme === 'dark' ? 'gelap' : 'terang'}`;

            button.innerHTML = theme === 'dark'
                ? '<i class="bi bi-sun" aria-hidden="true"></i>'
                : '<i class="bi bi-moon-stars" aria-hidden="true"></i>';
            button.setAttribute('aria-label', label);
            button.title = label;
        });
    };

    const updateLanguage = () => {
        root.lang = language;

        document.querySelectorAll('[data-language-toggle]').forEach((button) => {
            button.textContent = language.toUpperCase();
            const label = language === 'en'
                ? 'Switch language to Indonesian'
                : 'Ganti bahasa ke English';

            button.setAttribute('aria-label', label);
            button.title = label;
        });
    };

    updateTheme();
    updateLanguage();

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            theme = theme === 'dark' ? 'light' : 'dark';
            localStorage.setItem(themeKey, theme);
            updateTheme();
        });
    });

    document.querySelectorAll('[data-language-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            language = language === 'id' ? 'en' : 'id';
            localStorage.setItem(languageKey, language);
            updateLanguage();
            window.dispatchEvent(new CustomEvent('ebook-it-language-change', {
                detail: { language }
            }));
        });
    });

    window.addEventListener('storage', (event) => {
        if (event.key === themeKey && ['light', 'dark'].includes(event.newValue)) {
            theme = event.newValue;
            updateTheme();
        }

        if (event.key === languageKey && ['id', 'en'].includes(event.newValue)) {
            language = event.newValue;
            updateLanguage();
            window.dispatchEvent(new CustomEvent('ebook-it-language-change', {
                detail: { language }
            }));
        }
    });
})();
