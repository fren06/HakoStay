/* HakoStay dark mode toggle — loaded at bottom of every staff page */

function toggleTheme() {
    var html   = document.documentElement;
    var isDark = html.getAttribute('data-theme') === 'dark';
    if (isDark) {
        html.removeAttribute('data-theme');
        localStorage.setItem('hakoTheme', 'light');
    } else {
        html.setAttribute('data-theme', 'dark');
        localStorage.setItem('hakoTheme', 'dark');
    }
    _syncThemeBtn();
}

function _syncThemeBtn() {
    var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    var lbl  = document.getElementById('themeLabel');
    var icon = document.getElementById('themeIcon');
    if (lbl)  lbl.textContent = isDark ? 'Light Mode' : 'Dark Mode';
    if (icon) {
        icon.innerHTML = isDark
            /* sun — shown in dark mode to indicate "switch to light" */
            ? '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>'
            /* moon — shown in light mode to indicate "switch to dark" */
            : '<path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>';
    }
}

document.addEventListener('DOMContentLoaded', _syncThemeBtn);
