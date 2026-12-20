let tooltip = null;
let currentTarget = null;

function ensureTooltip() {
    if (tooltip) {
        return tooltip;
    }

    tooltip = document.createElement('div');
    tooltip.className = 'hover-tooltip';
    tooltip.setAttribute('role', 'presentation');
    tooltip.hidden = true;
    document.body.append(tooltip);

    return tooltip;
}

function show(target) {
    const text = target.getAttribute('data-tooltip');

    if (!text) {
        return;
    }

    currentTarget = target;
    const node = ensureTooltip();
    node.textContent = text;
    node.hidden = false;

    const targetBox = target.getBoundingClientRect();
    const tooltipBox = node.getBoundingClientRect();
    const top = Math.max(8, targetBox.top - tooltipBox.height - 8);
    const left = Math.min(
        window.innerWidth - tooltipBox.width - 8,
        Math.max(8, targetBox.left + targetBox.width / 2 - tooltipBox.width / 2)
    );

    node.style.top = `${top}px`;
    node.style.left = `${left}px`;
}

function hide(target = null) {
    if (target && target !== currentTarget) {
        return;
    }

    currentTarget = null;

    if (tooltip) {
        tooltip.hidden = true;
    }
}

export function initTooltips() {
    document.addEventListener('mouseover', (event) => {
        const target = event.target.closest?.('[data-tooltip]');

        if (target) {
            show(target);
        }
    });

    document.addEventListener('mouseout', (event) => {
        const target = event.target.closest?.('[data-tooltip]');

        if (target && !target.contains(event.relatedTarget)) {
            hide(target);
        }
    });

    document.addEventListener('focusin', (event) => {
        const target = event.target.closest?.('[data-tooltip]');

        if (target) {
            show(target);
        }
    });

    document.addEventListener('focusout', (event) => {
        const target = event.target.closest?.('[data-tooltip]');

        if (target) {
            hide(target);
        }
    });

    window.addEventListener('scroll', () => hide(), { passive: true });
}
