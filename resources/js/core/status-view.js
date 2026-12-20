/** Render one normalized status view into an existing status panel. */
export function renderStatus(target, view) {
    if (!target) {
        return;
    }

    const panel = target.matches('[data-status-panel]')
        ? target
        : target.querySelector('[data-status-panel]');

    if (!panel) {
        return;
    }

    if (target !== panel) {
        target.hidden = false;
    }

    panel.dataset.tone = view.tone;

    const number = panel.querySelector('[data-status-number]');
    const badge = panel.querySelector('[data-status-code]');
    const title = panel.querySelector('[data-status-title]');
    const message = panel.querySelector('[data-status-message]');

    if (number) {
        number.hidden = view.status === null || view.status === undefined;
        number.textContent = number.hidden ? '' : String(view.status);
    }

    if (badge) {
        badge.textContent = view.badge;
    }

    if (title) {
        title.textContent = view.title;
    }

    if (message) {
        message.textContent = view.message;
    }
}
