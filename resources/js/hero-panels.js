/**
 * Hero concept 2: expanding panels. One panel is open at a time; its progress
 * line fills over one interval and opens the next panel when it ends.
 */
function initHeroPanelGroup(root) {
    const panels = [...root.querySelectorAll('[data-hero-panel]')];
    const copies = [...root.querySelectorAll('[data-hero-copy]')];
    const track = root.querySelector('[data-hero-track]');
    const toggleButton = root.querySelector('[data-hero-toggle]');
    const status = root.querySelector('[data-hero-status]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let activeIndex = 0;
    let isPausedByUser = prefersReducedMotion;
    const holds = new Set();

    const updatePlayback = () => {
        root.toggleAttribute('data-playing', !isPausedByUser && holds.size === 0);
        status.setAttribute('aria-live', isPausedByUser ? 'polite' : 'off');
        toggleButton.setAttribute('aria-label', isPausedByUser ? 'Play slideshow' : 'Pause slideshow');
        toggleButton.querySelector('[data-hero-icon-pause]').classList.toggle('hidden', isPausedByUser);
        toggleButton.querySelector('[data-hero-icon-play]').classList.toggle('hidden', !isPausedByUser);
    };

    const setHold = (reason, isHeld) => {
        if (isHeld) {
            holds.add(reason);
        } else {
            holds.delete(reason);
        }

        updatePlayback();
    };

    const open = (index) => {
        activeIndex = (index + panels.length) % panels.length;

        panels.forEach((panel) => panel.removeAttribute('aria-current'));

        // Reflow between removing and re-adding the state so the progress line restarts from zero.
        const activePanel = panels[activeIndex];
        void activePanel.offsetWidth;
        activePanel.setAttribute('aria-current', 'true');

        // Copies come in two lists (titles, then descriptions), each one per panel.
        copies.forEach((copy, copyIndex) => {
            const isActive = copyIndex % panels.length === activeIndex;
            copy.toggleAttribute('data-active', isActive);
            copy.setAttribute('aria-hidden', String(!isActive));
        });

        status.textContent = `${activeIndex + 1} of ${panels.length}: ${activePanel.getAttribute('aria-label').replace(/^Show /, '')}`;
    };

    panels.forEach((panel, index) => {
        panel.addEventListener('click', () => {
            if (index !== activeIndex) {
                open(index);
            }
        });

        panel.querySelector('[data-hero-progress]').addEventListener('animationend', () => {
            if (index === activeIndex) {
                open(activeIndex + 1);
            }
        });
    });

    toggleButton.addEventListener('click', () => {
        isPausedByUser = !isPausedByUser;
        updatePlayback();
    });

    track.addEventListener('keydown', (event) => {
        const step = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[event.key];

        if (step) {
            event.preventDefault();
            open(activeIndex + step);
            panels[activeIndex].focus();
        }
    });

    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        track.addEventListener('pointerenter', () => setHold('hover', true));
        track.addEventListener('pointerleave', () => setHold('hover', false));
    }

    // Only keyboard focus holds the slideshow; a mouse click should not freeze it.
    root.addEventListener('focusin', (event) => {
        if (event.target.matches(':focus-visible')) {
            setHold('focus', true);
        }
    });
    root.addEventListener('focusout', (event) => {
        if (!root.contains(event.relatedTarget)) {
            setHold('focus', false);
        }
    });

    document.addEventListener('visibilitychange', () => setHold('hidden', document.hidden));

    open(0);
    updatePlayback();
}

export function initHeroPanels() {
    document.querySelectorAll('[data-hero-panels]').forEach(initHeroPanelGroup);
}
