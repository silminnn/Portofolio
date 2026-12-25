// Light/dark switch. The choice is remembered in this browser.
document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.addEventListener('click', () => {
        const dark = document.documentElement.classList.toggle('dark');
        try {
            localStorage.setItem('theme', dark ? 'dark' : 'light');
        } catch {
            // Storage can be blocked; the theme still changes for this page.
        }
    });
});
