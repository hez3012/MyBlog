export const TOAST_DURATION_MS = 7000;
export const MAX_TOASTS = 3;

/** Full duration when no time has passed; never below zero or above the limit. */
export function remainingMs(startedAt, now, duration = TOAST_DURATION_MS) {
    const elapsed = Math.max(0, now - startedAt);

    return Math.max(0, Math.min(duration, duration - elapsed));
}

/** How many existing toasts must leave before another can be added. */
export function overflowCount(length, max = MAX_TOASTS) {
    return Math.max(0, length - max + 1);
}

/** Percentage of time left, for the progress bar state. */
export function progressPercent(remaining, duration = TOAST_DURATION_MS) {
    if (duration <= 0) {
        return 0;
    }

    return Math.max(0, Math.min(100, (remaining / duration) * 100));
}
