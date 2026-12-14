/**
 * Opens and closes the full-screen mobile menu, locking the page scroll
 * while it is open and closing it on Escape or when the viewport grows
 * past the desktop breakpoint.
 */
function initMobileMenu() {
    const toggleButton = document.querySelector('[data-menu-toggle]');
    const menu = document.getElementById(toggleButton?.getAttribute('aria-controls'));

    if (!toggleButton || !menu) {
        return;
    }

    const openIcon = toggleButton.querySelector('[data-menu-icon-open]');
    const closeIcon = toggleButton.querySelector('[data-menu-icon-close]');

    const setMenuOpen = (isOpen) => {
        menu.hidden = !isOpen;
        toggleButton.setAttribute('aria-expanded', String(isOpen));
        openIcon.classList.toggle('hidden', isOpen);
        closeIcon.classList.toggle('hidden', !isOpen);
        document.documentElement.classList.toggle('overflow-hidden', isOpen);
    };

    toggleButton.addEventListener('click', () => setMenuOpen(menu.hidden));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu.hidden) {
            setMenuOpen(false);
            toggleButton.focus();
        }
    });

    window.matchMedia('(min-width: 64rem)').addEventListener('change', (event) => {
        if (event.matches) {
            setMenuOpen(false);
        }
    });
}

export function initNavigation() {
    initMobileMenu();
}
