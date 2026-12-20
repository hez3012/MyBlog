const CLOSE_ANIMATION = 'aklat-modal-out';
const CLOSE_FALLBACK_MS = 320;
const REDUCED_MOTION = '(prefers-reduced-motion: reduce)';

function prefersReducedMotion() {
    return window.matchMedia(REDUCED_MOTION).matches;
}

/** Show a native dialog with the shared fade/scale entrance. */
export function openModal(dialog) {
    if (!dialog || typeof dialog.showModal !== 'function') {
        return false;
    }

    if (dialog.open) {
        return true;
    }

    dialog.classList.remove('is-closing');
    dialog.classList.add('is-open');
    dialog.showModal();

    return true;
}

/** Play the exit animation, then close the dialog. */
export function closeModal(dialog) {
    if (!dialog?.open || dialog.classList.contains('is-closing')) {
        return;
    }

    if (prefersReducedMotion()) {
        dialog.classList.remove('is-open', 'is-closing');
        dialog.close();

        return;
    }

    dialog.classList.add('is-closing');

    let finished = false;

    const finish = () => {
        if (finished) {
            return;
        }

        finished = true;
        dialog.removeEventListener('animationend', onAnimationEnd);
        dialog.classList.remove('is-open', 'is-closing');

        if (dialog.open) {
            dialog.close();
        }
    };

    const onAnimationEnd = (event) => {
        if (event.target === dialog && event.animationName === CLOSE_ANIMATION) {
            finish();
        }
    };

    dialog.addEventListener('animationend', onAnimationEnd);
    window.setTimeout(finish, CLOSE_FALLBACK_MS);
}

/**
 * Wire Escape, backdrop clicks, and class cleanup once per dialog.
 * Escape is intercepted so the exit animation always plays.
 */
export function initModal(dialog) {
    if (!dialog || dialog.dataset.modalReady === 'true') {
        return;
    }

    dialog.dataset.modalReady = 'true';

    // Escape is handled on the document because focus can sit on <body> after
    // clicking a non-focusable area; preventing keydown keeps the native
    // dialog open long enough for the exit animation.
    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !dialog.open) {
            return;
        }

        // Keep the native dialog open even on a second Escape so the exit
        // animation is never cut short.
        event.preventDefault();
        closeModal(dialog);
    });

    dialog.addEventListener('cancel', (event) => {
        event.preventDefault();
        closeModal(dialog);
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            closeModal(dialog);
        }
    });
    dialog.addEventListener('close', () => {
        dialog.classList.remove('is-open', 'is-closing');
    });
}
