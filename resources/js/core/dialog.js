import { closeModal, initModal, openModal } from './modal.js';

let active = null;

function dialogRoot() {
    return document.querySelector('[data-confirm-dialog]');
}

function settle(value) {
    if (!active) {
        return;
    }

    const { resolve, accept, cancel, onAccept, onCancel } = active;
    active = null;

    accept?.removeEventListener('click', onAccept);
    cancel?.removeEventListener('click', onCancel);

    const dialog = dialogRoot();

    if (dialog?.open) {
        closeModal(dialog);
    }

    resolve(value);
}

/**
 * Open the shared confirmation dialog and resolve true only when confirmed.
 * @returns {Promise<boolean>}
 */
export function openConfirm({ title = 'Are you sure?', message = '', confirmLabel = 'Confirm' } = {}) {
    const dialog = dialogRoot();

    if (!dialog || typeof dialog.showModal !== 'function') {
        return Promise.resolve(false);
    }

    initModal(dialog);

    if (active) {
        settle(false);
    }

    if (dialog.open) {
        return Promise.resolve(false);
    }

    const titleEl = dialog.querySelector('[data-confirm-title]');
    const messageEl = dialog.querySelector('[data-confirm-message]');
    const accept = dialog.querySelector('[data-confirm-accept]');
    const cancel = dialog.querySelector('[data-confirm-cancel]');

    if (titleEl) {
        titleEl.textContent = title;
    }
    if (messageEl) {
        messageEl.textContent = message;
    }
    if (accept) {
        accept.textContent = confirmLabel;
    }

    return new Promise((resolve) => {
        const onAccept = () => {
            if (!dialog.classList.contains('is-closing')) {
                settle(true);
            }
        };
        const onCancel = () => {
            if (!dialog.classList.contains('is-closing')) {
                settle(false);
            }
        };

        active = { resolve, accept, cancel, onAccept, onCancel };

        accept?.addEventListener('click', onAccept);
        cancel?.addEventListener('click', onCancel);

        // Escape and backdrop close through the shared modal controller; the
        // close event then resolves the promise as a cancellation.
        dialog.addEventListener('close', () => settle(false), { once: true });

        openModal(dialog);
        cancel?.focus();
    });
}
