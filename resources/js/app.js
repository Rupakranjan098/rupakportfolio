// Dark mode toggle with localStorage persistence
document.addEventListener('DOMContentLoaded', () => {
    const skeleton = document.getElementById('page-skeleton');
    if (skeleton) {
        document.querySelectorAll('a[href^="/"], a[href^="' + window.location.origin + '"]').forEach((link) => {
            if (link.hasAttribute('download') || link.getAttribute('target') === '_blank' || link.getAttribute('href')?.includes('#')) return;
            link.addEventListener('click', () => {
                skeleton.classList.remove('opacity-0', 'pointer-events-none');
            });
        });
    }

    const html = document.documentElement;
    const themeToggle = document.getElementById('theme-toggle');

    const applyTheme = (isDark) => {
        html.classList.toggle('dark', isDark);
        if (themeToggle) {
            themeToggle.setAttribute('aria-pressed', String(isDark));
        }
    };

    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        applyTheme(true);
    }

    themeToggle?.addEventListener('click', () => {
        const isDark = !html.classList.contains('dark');
        applyTheme(isDark);
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });

    document.getElementById('theme-toggle-mobile')?.addEventListener('click', () => {
        const isDark = !html.classList.contains('dark');
        applyTheme(isDark);
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });

    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    mobileMenuBtn?.addEventListener('click', () => {
        const expanded = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
        mobileMenuBtn.setAttribute('aria-expanded', String(!expanded));
        mobileMenu?.classList.toggle('hidden');
    });

    // Hero "One developer. Two screens." Web / App device toggle
    const screenBtns = document.querySelectorAll('[data-screen-toggle]');
    const deviceFrame = document.getElementById('hero-device-frame');
    const browserChrome = document.getElementById('hero-browser-chrome');
    const phoneChrome = document.getElementById('hero-phone-chrome');
    const webPanel = document.getElementById('hero-web-panel');
    const appPanel = document.getElementById('hero-app-panel');

    if (screenBtns.length && deviceFrame) {
        screenBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const mode = btn.getAttribute('data-screen-toggle');
                const isApp = mode === 'app';

                screenBtns.forEach((b) => {
                    const active = b.getAttribute('data-screen-toggle') === mode;
                    b.setAttribute('aria-pressed', String(active));
                    b.classList.toggle('bg-[#B8965A]', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('shadow-sm', active);
                    b.classList.toggle('text-[#14123A]', !active);
                    b.classList.toggle('dark:text-[#EEF0FF]', !active);
                });

                const macbookBase = document.getElementById('hero-macbook-base');
                const phoneHomebar = document.getElementById('hero-phone-homebar');

                if (isApp) {
                    deviceFrame.classList.remove('w-full', 'max-w-3xl', 'rounded-2xl');
                    deviceFrame.classList.add('w-[300px]', 'max-w-full', 'rounded-[2.75rem]');
                    browserChrome?.classList.add('hidden');
                    macbookBase?.classList.add('hidden');
                    phoneChrome?.classList.remove('hidden');
                    phoneHomebar?.classList.remove('hidden');
                    webPanel?.classList.add('hidden');
                    appPanel?.classList.remove('hidden');
                } else {
                    deviceFrame.classList.remove('w-[300px]', 'max-w-full', 'rounded-[2.75rem]');
                    deviceFrame.classList.add('w-full', 'max-w-3xl', 'rounded-2xl');
                    phoneChrome?.classList.add('hidden');
                    phoneHomebar?.classList.add('hidden');
                    browserChrome?.classList.remove('hidden');
                    macbookBase?.classList.remove('hidden');
                    appPanel?.classList.add('hidden');
                    webPanel?.classList.remove('hidden');
                }
            });
        });
    }
});
