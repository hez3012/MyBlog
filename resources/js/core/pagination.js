export function parsePageParam(value) {
    const text = typeof value === 'string' ? value.trim() : '';

    if (!/^[1-9]\d*$/.test(text)) {
        return 1;
    }

    const page = Number(text);

    return Number.isSafeInteger(page) ? page : 1;
}

export function buildPageItems(currentPage, totalPages) {
    const total = Math.max(0, Number(totalPages) || 0);
    const current = Math.min(Math.max(1, Number(currentPage) || 1), Math.max(1, total));

    if (total <= 7) {
        return Array.from({ length: total }, (_, index) => index + 1);
    }

    const pages = new Set([1, total, current, current - 1, current + 1]);

    if (current <= 3) {
        pages.add(2);
        pages.add(3);
        pages.add(4);
    }

    if (current >= total - 2) {
        pages.add(total - 1);
        pages.add(total - 2);
        pages.add(total - 3);
    }

    const sorted = [...pages].filter((page) => page >= 1 && page <= total).sort((a, b) => a - b);
    const items = [];
    let previous = 0;

    sorted.forEach((page) => {
        if (previous && page - previous > 1) {
            items.push('ellipsis');
        }

        items.push(page);
        previous = page;
    });

    return items;
}

export function pageUrl(basePath, params, page) {
    const search = new URLSearchParams();

    Object.entries(params || {}).forEach(([key, value]) => {
        if (value === null || value === undefined || value === '' || key === 'page') {
            return;
        }

        search.set(key, String(value));
    });

    if (page > 1) {
        search.set('page', String(page));
    }

    const query = search.toString();

    return query ? `${basePath}?${query}` : basePath;
}
