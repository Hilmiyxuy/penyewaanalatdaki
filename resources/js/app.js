import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Function to get initial theme
function getInitialTheme() {
    if (typeof window !== 'undefined' && window.localStorage) {
        const stored = localStorage.getItem('theme');
        if (stored === 'dark' || stored === 'light') {
            return stored;
        }
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            return 'dark';
        }
    }
    return 'dark';
}

function applyTheme(theme) {
    if (theme === 'dark') {
        document.documentElement.classList.add('dark');
        document.documentElement.classList.remove('light');
    } else {
        document.documentElement.classList.remove('dark');
        document.documentElement.classList.add('light');
    }
    try {
        localStorage.setItem('theme', theme);
    } catch (e) {}
    window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme } }));
}

window.toggleTheme = function() {
    const isDark = document.documentElement.classList.contains('dark');
    const next = isDark ? 'light' : 'dark';
    applyTheme(next);
    if (window.Alpine && window.Alpine.store('theme')) {
        window.Alpine.store('theme').current = next;
    }
    return next;
};

Alpine.store('theme', {
    current: getInitialTheme(),
    isDark() {
        return this.current === 'dark';
    },
    toggle() {
        const next = window.toggleTheme();
        this.current = next;
    },
    set(theme) {
        applyTheme(theme);
        this.current = theme;
    }
});

window.addEventListener('storage', (e) => {
    if (e.key === 'theme') {
        const theme = e.newValue || 'dark';
        applyTheme(theme);
        if (window.Alpine && window.Alpine.store('theme')) {
            window.Alpine.store('theme').current = theme;
        }
    }
});

Alpine.start();
