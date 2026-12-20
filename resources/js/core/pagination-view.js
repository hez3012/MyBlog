import { buildPageItems, pageUrl } from './pagination.js';

export function renderPagination({ bar, nav, summary, basePath, params, page, totalPages, totalItems, label = 'items' }) {
    if (!bar || !nav) {
        return;
    }

    if (!totalPages || totalPages <= 1) {
        bar.hidden = true;
        nav.replaceChildren();

        if (summary) {
            summary.textContent = '';
        }

        return;
    }

    bar.hidden = false;

    if (summary) {
        summary.textContent = `Page ${page} of ${totalPages} · ${totalItems} ${label}`;
    }

    const link = (targetPage, text, { active = false, disabled = false, ariaLabel = '' } = {}) => {
        if (disabled) {
            const span = document.createElement('span');
            span.className = 'pagination__link pagination__link--disabled';
            span.setAttribute('aria-disabled', 'true');
            span.textContent = text;

            return span;
        }

        if (active) {
            const span = document.createElement('span');
            span.className = 'pagination__link pagination__link--active';
            span.setAttribute('aria-current', 'page');
            span.textContent = text;

            return span;
        }

        const anchor = document.createElement('a');
        anchor.className = 'pagination__link';
        anchor.href = pageUrl(basePath, params, targetPage);
        anchor.textContent = text;

        if (ariaLabel) {
            anchor.setAttribute('aria-label', ariaLabel);
        }

        return anchor;
    };

    const fragment = document.createDocumentFragment();
    fragment.append(link(page - 1, 'Prev', { disabled: page <= 1, ariaLabel: 'Previous page' }));

    buildPageItems(page, totalPages).forEach((item) => {
        if (item === 'ellipsis') {
            const ellipsis = document.createElement('span');
            ellipsis.className = 'pagination__ellipsis';
            ellipsis.textContent = '…';
            fragment.append(ellipsis);

            return;
        }

        fragment.append(link(item, String(item), { active: item === page, ariaLabel: `Page ${item}` }));
    });

    fragment.append(link(page + 1, 'Next', { disabled: page >= totalPages, ariaLabel: 'Next page' }));
    nav.replaceChildren(fragment);
}
