function initGuestIcons() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
}

document.addEventListener('DOMContentLoaded', initGuestIcons);
window.addEventListener('load', initGuestIcons);

function toggleGuestTheme() {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('dompetku_theme_v1', isDark ? 'dark' : 'light');
}