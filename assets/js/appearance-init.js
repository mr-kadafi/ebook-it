(() => {
    const theme = localStorage.getItem('ebook-it-theme');
    const language = localStorage.getItem('ebook-it-language');

    document.documentElement.dataset.theme = ['light', 'dark'].includes(theme)
        ? theme
        : (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    document.documentElement.lang = language === 'en' ? 'en' : 'id';
})();
