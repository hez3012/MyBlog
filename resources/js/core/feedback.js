import { statusView } from './status-map.js';
import { renderStatus } from './status-view.js';
import { showToast } from './toast.js';

const PENDING_TOAST_KEY = 'myblog.pending-toast';

export function initFeedback() {
    const region = document.querySelector('[data-toast-region]');

    if (region) {
        region.dataset.ready = 'true';
    }

    const pending = consumePendingToast();

    if (pending) {
        showToast(statusView(pending.code, pending.status));
    }
}

export function setPendingToast(toast) {
    try {
        window.sessionStorage.setItem(PENDING_TOAST_KEY, JSON.stringify(toast));
    } catch {
    }
}

export function consumePendingToast() {
    try {
        const raw = window.sessionStorage.getItem(PENDING_TOAST_KEY);

        if (!raw) {
            return null;
        }

        window.sessionStorage.removeItem(PENDING_TOAST_KEY);

        const parsed = JSON.parse(raw);

        return typeof parsed?.code === 'string' ? parsed : null;
    } catch {
        return null;
    }
}

export function showStatus(target, view) {
    renderStatus(target, view);
}

export function showStatusForError(target, error) {
    showStatus(target, statusView(error?.code, error?.status));
    showToast(statusView(error?.code, error?.status));
}

export function hideStatus(target) {
    if (target) {
        target.hidden = true;
    }
}
