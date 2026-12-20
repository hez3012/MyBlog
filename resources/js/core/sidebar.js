export function initSidebar() {
    const rail = document.querySelector('[data-rail]');

    if (!rail) {
        return;
    }

    const items = rail.querySelectorAll('[data-rail-item]');

    items.forEach((item) => {
        const showTooltip = () => item.classList.add('is-tooltip-visible');
        const hideTooltip = () => item.classList.remove('is-tooltip-visible');

        item.addEventListener('mouseenter', showTooltip);
        item.addEventListener('mouseleave', hideTooltip);
        item.addEventListener('focus', showTooltip);
        item.addEventListener('blur', hideTooltip);
    });
}
