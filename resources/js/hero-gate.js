const WIPE_DURATION = 1100;
const WIPE_EASING = 'cubic-bezier(0.77, 0, 0.18, 1)';
const SWIPE_THRESHOLD = 60;

/**
 * Hero concept 3: the sliding gate. The next photograph slides in over the
 * current one like a gate opening, led by a thin bright edge, while the
 * photograph underneath recedes slightly.
 */
function initHeroGateGroup(root) {
    const stage = root.querySelector('[data-gate-stage]');
    const images = [...root.querySelectorAll('[data-gate-image]')];
    const edge = root.querySelector('[data-gate-edge]');
    const copies = [...root.querySelectorAll('[data-gate-copy]')];
    const rows = [...root.querySelectorAll('[data-gate-row]')];
    const counter = root.querySelector('[data-gate-count]');
    const toggleButton = root.querySelector('[data-gate-toggle]');
    const status = root.querySelector('[data-gate-status]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let activeIndex = 0;
    let isPausedByUser = prefersReducedMotion;
    let runningAnimations = [];
    const holds = new Set();

    const updatePlayback = () => {
        root.toggleAttribute('data-playing', !isPausedByUser && holds.size === 0);
        status.setAttribute('aria-live', isPausedByUser ? 'polite' : 'off');
        toggleButton.setAttribute('aria-label', isPausedByUser ? 'Play slideshow' : 'Pause slideshow');
        toggleButton.querySelector('[data-gate-icon-pause]').classList.toggle('hidden', isPausedByUser);
        toggleButton.querySelector('[data-gate-icon-play]').classList.toggle('hidden', !isPausedByUser);
    };

    const setHold = (reason, isHeld) => {
        if (isHeld) {
            holds.add(reason);
        } else {
            holds.delete(reason);
        }

        updatePlayback();
    };

    /** Shows one photograph on top and hides the rest, with no motion. */
    const settleImages = (topIndex) => {
        images.forEach((image, index) => {
            const isTop = index === topIndex;
            image.style.zIndex = isTop ? '2' : '0';
            image.style.opacity = isTop ? '1' : '0';
            image.style.clipPath = '';
            image.style.scale = '';
            image.style.filter = '';
            image.setAttribute('aria-hidden', String(!isTop));
        });
    };

    const finishRunningAnimations = () => {
        runningAnimations.forEach((animation) => animation.cancel());
        runningAnimations = [];
    };

    const wipe = (fromIndex, toIndex, direction) => {
        finishRunningAnimations();
        settleImages(fromIndex);

        const incoming = images[toIndex];
        const outgoing = images[fromIndex];
        incoming.style.zIndex = '3';
        incoming.style.opacity = '1';
        incoming.setAttribute('aria-hidden', 'false');
        outgoing.setAttribute('aria-hidden', 'true');

        if (prefersReducedMotion) {
            settleImages(toIndex);

            return;
        }

        const isForward = direction > 0;
        const timing = { duration: WIPE_DURATION, easing: WIPE_EASING, fill: 'forwards' };

        runningAnimations = [
            incoming.animate(
                [
                    { clipPath: isForward ? 'inset(0 0 0 100%)' : 'inset(0 100% 0 0)', scale: '1.06' },
                    { clipPath: 'inset(0 0 0 0)', scale: '1' },
                ],
                timing,
            ),
            outgoing.animate(
                [
                    { scale: '1', filter: 'brightness(1)' },
                    { scale: '1.04', filter: 'brightness(0.55)' },
                ],
                timing,
            ),
            edge.animate(
                [
                    { left: isForward ? '100%' : '0%', opacity: 0 },
                    { opacity: 1, offset: 0.08 },
                    { opacity: 1, offset: 0.8 },
                    { left: isForward ? '0%' : '100%', opacity: 0 },
                ],
                timing,
            ),
        ];

        runningAnimations[0].finished
            .then(() => {
                finishRunningAnimations();
                settleImages(toIndex);
            })
            .catch(() => {
                // Cancelled by a newer change; that change settles the images itself.
            });
    };

    const show = (index, direction = 1) => {
        const nextIndex = (index + images.length) % images.length;

        if (nextIndex === activeIndex) {
            return;
        }

        wipe(activeIndex, nextIndex, direction);
        activeIndex = nextIndex;

        copies.forEach((copy, copyIndex) => {
            const isActive = copyIndex === activeIndex;
            copy.toggleAttribute('data-active', isActive);
            copy.setAttribute('aria-hidden', String(!isActive));
        });

        rows.forEach((row) => row.removeAttribute('aria-current'));

        // Reflow between removing and re-adding the state so the progress line restarts from zero.
        void rows[activeIndex].offsetWidth;
        rows[activeIndex].setAttribute('aria-current', 'true');

        counter.textContent = String(activeIndex + 1).padStart(2, '0');
        status.textContent = rows[activeIndex].getAttribute('aria-label').replace(/^Show project /, 'Project ');
    };

    const next = () => show(activeIndex + 1, 1);
    const previous = () => show(activeIndex - 1, -1);

    rows.forEach((row, index) => {
        row.addEventListener('click', () => show(index, index > activeIndex ? 1 : -1));
        row.querySelector('[data-hero-progress]').addEventListener('animationend', () => {
            if (index === activeIndex) {
                next();
            }
        });
    });

    root.querySelector('[data-gate-next]').addEventListener('click', next);
    root.querySelector('[data-gate-prev]').addEventListener('click', previous);

    toggleButton.addEventListener('click', () => {
        isPausedByUser = !isPausedByUser;
        updatePlayback();
    });

    root.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') {
            next();
        } else if (event.key === 'ArrowLeft') {
            previous();
        }
    });

    /* Swipe the photograph on touch screens. */
    let swipeStartX = null;

    stage.addEventListener('pointerdown', (event) => {
        swipeStartX = event.clientX;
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

    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        stage.addEventListener('pointerenter', () => setHold('hover', true));
        stage.addEventListener('pointerleave', () => setHold('hover', false));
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

    settleImages(0);
    updatePlayback();
}

export function initHeroGates() {
    document.querySelectorAll('[data-hero-gate]').forEach(initHeroGateGroup);
}
