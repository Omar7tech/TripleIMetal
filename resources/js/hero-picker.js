const REVEAL_DURATION = 1000;
const REVEAL_EASING = 'cubic-bezier(0.77, 0, 0.18, 1)';
const SWIPE_THRESHOLD = 60;

/**
 * Hero concept 4: the picker. Choosing a photograph (or waiting one interval)
 * reveals it over the current one, travelling the same way the selection moved:
 * vertically beside the desktop column, horizontally above the mobile strip.
 */
function initHeroPickerGroup(root) {
    const stage = root.querySelector('[data-picker-stage]');
    const list = root.querySelector('[data-picker-list]');
    const images = [...root.querySelectorAll('[data-picker-image]')];
    const copies = [...root.querySelectorAll('[data-picker-copy]')];
    const thumbs = [...root.querySelectorAll('[data-picker-thumb]')];
    const toggleButton = root.querySelector('[data-picker-toggle]');
    const status = root.querySelector('[data-picker-status]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isColumnLayout = window.matchMedia('(width >= 64rem)');

    let activeIndex = 0;
    let isPausedByUser = prefersReducedMotion;
    let runningAnimations = [];
    const holds = new Set();

    const updatePlayback = () => {
        root.toggleAttribute('data-playing', !isPausedByUser && holds.size === 0);
        status.setAttribute('aria-live', isPausedByUser ? 'polite' : 'off');
        toggleButton.setAttribute('aria-label', isPausedByUser ? 'Play slideshow' : 'Pause slideshow');
        toggleButton.querySelector('[data-picker-icon-pause]').classList.toggle('hidden', isPausedByUser);
        toggleButton.querySelector('[data-picker-icon-play]').classList.toggle('hidden', !isPausedByUser);
    };

    const setHold = (reason, isHeld) => {
        if (isHeld) {
            holds.add(reason);
        } else {
            holds.delete(reason);
        }

        updatePlayback();
    };

    /** Shows one photograph, optionally keeping another visible underneath it. */
    const stackImages = (topIndex, underIndex = null) => {
        images.forEach((image, index) => {
            image.style.opacity = index === topIndex || index === underIndex ? '1' : '0';
            image.style.zIndex = index === topIndex ? '-15' : '-20';
            image.setAttribute('aria-hidden', String(index !== topIndex));
        });
    };

    const cancelRunningAnimations = () => {
        runningAnimations.forEach((animation) => animation.cancel());
        runningAnimations = [];
    };

    const reveal = (fromIndex, toIndex, direction) => {
        cancelRunningAnimations();

        if (prefersReducedMotion) {
            stackImages(toIndex);

            return;
        }

        stackImages(toIndex, fromIndex);

        const isForward = direction > 0;
        const hiddenClip = isColumnLayout.matches
            ? isForward ? 'inset(100% 0 0 0)' : 'inset(0 0 100% 0)'
            : isForward ? 'inset(0 0 0 100%)' : 'inset(0 100% 0 0)';
        const timing = { duration: REVEAL_DURATION, easing: REVEAL_EASING };

        runningAnimations = [
            images[toIndex].animate(
                [
                    { clipPath: hiddenClip, scale: '1.08' },
                    { clipPath: 'inset(0 0 0 0)', scale: '1' },
                ],
                timing,
            ),
            images[fromIndex].animate([{ scale: '1' }, { scale: '1.04' }], timing),
        ];

        runningAnimations[0].finished
            .then(() => stackImages(toIndex))
            .catch(() => {
                // Cancelled by a newer choice, which stacks the images itself.
            });
    };

    /** Keeps the current thumbnail in view in the mobile strip without moving the page. */
    const scrollThumbIntoStrip = (thumb) => {
        const listBox = list.getBoundingClientRect();
        const thumbBox = thumb.getBoundingClientRect();

        list.scrollBy({
            left: thumbBox.left + thumbBox.width / 2 - (listBox.left + listBox.width / 2),
            behavior: prefersReducedMotion ? 'auto' : 'smooth',
        });
    };

    const show = (index, direction) => {
        const nextIndex = (index + images.length) % images.length;

        if (nextIndex === activeIndex) {
            return;
        }

        reveal(activeIndex, nextIndex, direction);
        activeIndex = nextIndex;

        copies.forEach((copy, copyIndex) => {
            const isActive = copyIndex === activeIndex;
            copy.toggleAttribute('data-active', isActive);
            copy.setAttribute('aria-hidden', String(!isActive));
        });

        thumbs.forEach((thumb) => thumb.removeAttribute('aria-current'));

        const activeThumb = thumbs[activeIndex];
        // Reflow between removing and re-adding the state so the progress line restarts from zero.
        void activeThumb.offsetWidth;
        activeThumb.setAttribute('aria-current', 'true');
        scrollThumbIntoStrip(activeThumb);

        status.textContent = activeThumb.getAttribute('aria-label').replace(/^Show project /, 'Project ');
    };

    const next = () => show(activeIndex + 1, 1);
    const previous = () => show(activeIndex - 1, -1);

    thumbs.forEach((thumb, index) => {
        thumb.addEventListener('click', () => show(index, index > activeIndex ? 1 : -1));
        thumb.querySelector('[data-hero-progress]').addEventListener('animationend', () => {
            if (index === activeIndex) {
                next();
            }
        });
    });

    toggleButton.addEventListener('click', () => {
        isPausedByUser = !isPausedByUser;
        updatePlayback();
    });

    list.addEventListener('keydown', (event) => {
        const step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[event.key];

        if (!step) {
            return;
        }

        event.preventDefault();
        show(activeIndex + step, step);
        thumbs[activeIndex].focus({ preventScroll: true });
    });

    /* Swipe the photograph on touch screens. */
    let swipeStartX = null;

    stage.addEventListener('pointerdown', (event) => {
        swipeStartX = event.pointerType === 'mouse' ? null : event.clientX;
    });

    stage.addEventListener('pointerup', (event) => {
        if (swipeStartX === null) {
            return;
        }

        const deltaX = event.clientX - swipeStartX;
        swipeStartX = null;

        if (deltaX <= -SWIPE_THRESHOLD) {
            next();
        } else if (deltaX >= SWIPE_THRESHOLD) {
            previous();
        }
    });

    stage.addEventListener('pointercancel', () => {
        swipeStartX = null;
    });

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

    stackImages(0);
    updatePlayback();
}

export function initHeroPickers() {
    document.querySelectorAll('[data-hero-picker]').forEach(initHeroPickerGroup);
}
