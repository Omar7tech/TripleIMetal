const VISIBLE_DEPTH = 3;
const SWIPE_THRESHOLD = 70;

/**
 * Card position in the deck relative to the active slide: 0 is the front
 * card, 1 and 2 peek behind it, the previous card waits "out" to the left
 * and the rest are hidden at the back.
 */
function stackPosition(cardIndex, activeIndex, cardCount) {
    const offset = (cardIndex - activeIndex + cardCount) % cardCount;

    if (offset < VISIBLE_DEPTH) {
        return String(offset);
    }

    return offset === cardCount - 1 ? 'out' : 'hidden';
}

function initHeroCarousel(root) {
    const deck = root.querySelector('[data-hero-deck]');
    const cards = [...root.querySelectorAll('[data-hero-card]')];
    const copies = [...root.querySelectorAll('[data-hero-copy]')];
    const dots = [...root.querySelectorAll('[data-hero-dot]')];
    const counter = root.querySelector('[data-hero-count]');
    const label = root.querySelector('[data-hero-label]');
    const labels = dots.map((dot) => dot.getAttribute('aria-label').replace(/^Show slide \d+: /, ''));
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

    const goTo = (index) => {
        activeIndex = (index + cards.length) % cards.length;

        cards.forEach((card, cardIndex) => {
            const isActive = cardIndex === activeIndex;
            card.dataset.stack = stackPosition(cardIndex, activeIndex, cards.length);
            card.setAttribute('aria-hidden', String(!isActive));
        });

        copies.forEach((copy, copyIndex) => {
            const isActive = copyIndex === activeIndex;
            copy.toggleAttribute('data-active', isActive);
            copy.setAttribute('aria-hidden', String(!isActive));
        });

        dots.forEach((dot) => dot.removeAttribute('aria-current'));

        // Force a reflow between removing and re-adding the state so the
        // progress animation restarts from zero, even on rapid clicks.
        const activeDot = dots[activeIndex];
        void activeDot.offsetWidth;
        activeDot.setAttribute('aria-current', 'true');

        counter.textContent = String(activeIndex + 1).padStart(2, '0');
        label.textContent = labels[activeIndex];
        status.textContent = cards[activeIndex].getAttribute('aria-label');
    };

    const next = () => goTo(activeIndex + 1);
    const previous = () => goTo(activeIndex - 1);

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => goTo(index));
        dot.querySelector('[data-hero-progress]').addEventListener('animationend', () => {
            if (index === activeIndex) {
                next();
            }
        });
    });

    root.querySelector('[data-hero-prev]').addEventListener('click', previous);
    root.querySelector('[data-hero-next]').addEventListener('click', next);

    toggleButton.addEventListener('click', () => {
        isPausedByUser = !isPausedByUser;
        updatePlayback();
    });

    root.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            previous();
        } else if (event.key === 'ArrowRight') {
            next();
        }
    });

    /* Drag or swipe the front card; a plain tap deals the next card. */
    let drag = null;

    deck.addEventListener('pointerdown', (event) => {
        const card = event.target.closest('[data-hero-card]');

        if (!card || card.dataset.stack !== '0' || event.button !== 0) {
            return;
        }

        drag = { card, startX: event.clientX, deltaX: 0, pointerId: event.pointerId };
        if (deck.isConnected && card.hasPointerCapture && !card.hasPointerCapture(event.pointerId)) {
            try {
                card.setPointerCapture(event.pointerId);
            } catch {
                // The pointer already ended (e.g. a very fast tap); the drag still works without capture.
            }
        }
        card.toggleAttribute('data-dragging', true);
        setHold('drag', true);
    });

    deck.addEventListener('pointermove', (event) => {
        if (!drag || event.pointerId !== drag.pointerId) {
            return;
        }

        drag.deltaX = event.clientX - drag.startX;
        drag.card.style.transform = `translateX(${drag.deltaX}px) rotate(${drag.deltaX / 45}deg)`;
    });

    const endDrag = (event) => {
        if (!drag || event.pointerId !== drag.pointerId) {
            return;
        }

        const { card, deltaX } = drag;
        drag = null;
        card.removeAttribute('data-dragging');
        card.style.transform = '';
        setHold('drag', false);

        if (deltaX <= -SWIPE_THRESHOLD || Math.abs(deltaX) < 6) {
            next();
        } else if (deltaX >= SWIPE_THRESHOLD) {
            previous();
        }
    };

    deck.addEventListener('pointerup', endDrag);
    deck.addEventListener('pointercancel', endDrag);

    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        deck.addEventListener('pointerenter', () => setHold('hover', true));
        deck.addEventListener('pointerleave', () => setHold('hover', false));
    }

    // Only keyboard focus holds the slideshow; a mouse click on an arrow should not freeze it.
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

    goTo(0);
    updatePlayback();
}

export function initHeroCarousels() {
    document.querySelectorAll('[data-hero-carousel]').forEach(initHeroCarousel);
}
