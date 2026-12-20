import { TOAST_DURATION_MS, overflowCount, remainingMs } from './toast-timer.js';

const liveToasts = [];

function region() {
    return document.querySelector('[data-toast-region]');
}

function dismiss(entry) {
    if (entry.closed) {
        return;
    }

    entry.closed = true;
    entry.animation?.cancel();
    window.clearTimeout(entry.timer);

    const index = liveToasts.indexOf(entry);
    if (index >= 0) {
        liveToasts.splice(index, 1);
    }

    entry.element.classList.add('is-leaving');
    window.setTimeout(() => entry.element.remove(), 180);
}

function startProgress(entry) {
    const bar = entry.element.querySelector('[data-toast-progress]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (bar && reducedMotion) {
        bar.hidden = true;
    }

    if (!bar || reducedMotion || typeof bar.animate !== 'function') {
        if (bar && !reducedMotion) {
            bar.style.transition = `transform ${entry.remaining}ms linear`;
            requestAnimationFrame(() => {
                bar.style.transform = 'scaleX(0)';
            });
        }

        entry.timer = window.setTimeout(() => dismiss(entry), entry.remaining);
        entry.startedAt = window.performance.now();

        return;
    }

    entry.animation = bar.animate(
        [{ transform: 'scaleX(1)' }, { transform: 'scaleX(0)' }],
        { duration: entry.remaining, easing: 'linear', fill: 'forwards' }
    );
    entry.animation.addEventListener('finish', () => dismiss(entry), { once: true });

    entry.timer = window.setTimeout(() => dismiss(entry), entry.remaining);
    entry.startedAt = window.performance.now();
}

function pause(entry) {
    if (entry.closed || entry.paused) {
        return;
    }

    entry.remaining = remainingMs(entry.startedAt, window.performance.now());
    entry.paused = true;
    entry.animation?.pause();
    window.clearTimeout(entry.timer);
}

function resume(entry) {
    if (entry.closed || !entry.paused) {
        return;
    }

    entry.paused = false;
    entry.remaining = Math.max(0, entry.remaining);

    if (entry.remaining <= 0) {
        dismiss(entry);
        return;
    }

    if (entry.animation) {
        entry.animation.play();
        entry.timer = window.setTimeout(() => dismiss(entry), entry.remaining);
        entry.startedAt = window.performance.now() - (TOAST_DURATION_MS - entry.remaining);
    } else {
        startProgress(entry);
    }
}

/**
 * Show one accessible, auto-dismissing notification.
 * @param {{tone?: string, title: string, message: string, badge?: string}} view
 */
export function showToast({ tone = 'info', title, message, badge = '' }) {
    const host = region();

    if (!host) {
        return null;
    }

    const overflow = overflowCount(liveToasts.length);

    for (let index = 0; index < overflow; index += 1) {
        dismiss(liveToasts[0]);
    }

    const isError = tone === 'danger' || tone === 'warning';
    const element = document.createElement('div');
    element.className = `toast toast--${tone}`;
    element.setAttribute('role', isError ? 'alert' : 'status');
    element.setAttribute('aria-atomic', 'true');

    const body = document.createElement('div');
    body.className = 'toast__body';

    if (badge) {
        const badgeEl = document.createElement('span');
        badgeEl.className = 'toast__badge';
        badgeEl.textContent = badge;
        body.append(badgeEl);
    }

    const titleEl = document.createElement('strong');
    titleEl.className = 'toast__title';
    titleEl.textContent = title;
    body.append(titleEl);

    const messageEl = document.createElement('p');
    messageEl.className = 'toast__message';
    messageEl.textContent = message;
    body.append(messageEl);

    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'toast__close';
    close.setAttribute('aria-label', 'Dismiss notification');
    close.textContent = '\u00d7';

    const progress = document.createElement('span');
    progress.className = 'toast__progress';
    progress.setAttribute('data-toast-progress', '');
    progress.setAttribute('aria-hidden', 'true');

    element.append(body, close, progress);
    host.append(element);

    const entry = {
        element,
        animation: null,
        timer: 0,
        startedAt: window.performance.now(),
        remaining: TOAST_DURATION_MS,
        paused: false,
        closed: false,
    };

    liveToasts.push(entry);

    close.addEventListener('click', () => dismiss(entry), { once: true });
    element.addEventListener('mouseenter', () => pause(entry));
    element.addEventListener('mouseleave', () => resume(entry));
    element.addEventListener('focusin', () => pause(entry));
    element.addEventListener('focusout', (event) => {
        if (!element.contains(event.relatedTarget)) {
            resume(entry);
        }
    });

    startProgress(entry);

    return entry;
}

export function initToasts() {
    document.addEventListener('visibilitychange', () => {
        liveToasts.forEach((entry) => {
            if (document.hidden) {
                pause(entry);
            } else {
                resume(entry);
            }
        });
    });
}
