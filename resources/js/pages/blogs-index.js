import { ApiError, deleteJson, getJson } from '../core/api.js';
import { openConfirm } from '../core/dialog.js';
import { hideStatus, showStatusForError } from '../core/feedback.js';
import { formatDate, pluralize, truncate } from '../core/format.js';
import { parsePageParam, pageUrl } from '../core/pagination.js';
import { renderPagination } from '../core/pagination-view.js';
import { statusView } from '../core/status-map.js';
import { showToast } from '../core/toast.js';

export function initBlogsIndex() {
    const root = document.querySelector('[data-blogs-index]');

    if (!root) {
        return;
    }

    const refs = {
        panel: root.querySelector('[data-panel]'),
        loading: root.querySelector('[data-loading]'),
        empty: root.querySelector('[data-empty]'),
        emptyTitle: root.querySelector('[data-empty] .empty-state__title'),
        emptyDescription: root.querySelector('[data-empty] .empty-state__description'),
        emptyDefault: root.querySelector('[data-empty-default]'),
        emptyFiltered: root.querySelector('[data-empty-filtered]'),
        emptyPage: root.querySelector('[data-empty-page]'),
        status: root.querySelector('[data-status]'),
        list: root.querySelector('[data-list]'),
        cards: root.querySelector('[data-cards]'),
        count: root.querySelector('[data-count]'),
        retry: root.querySelector('[data-retry]'),
        paginationBar: root.querySelector('[data-pagination-bar]'),
        pagination: root.querySelector('[data-pagination]'),
        paginationSummary: root.querySelector('[data-pagination-summary]'),
        authorSelect: root.querySelector('[data-author-select]'),
        categorySelect: root.querySelector('[data-category-select]'),
        tagFilter: root.querySelector('[data-tag-filter]'),
    };

    const template = root.querySelector('#blog-card-template');

    if (!refs.panel || !refs.loading || !refs.empty || !refs.status || !refs.list || !refs.cards || !template) {
        return;
    }

    const params = new URLSearchParams(window.location.search);
    const current = {
        q: (params.get('q') ?? '').trim(),
        author_id: (params.get('author_id') ?? '').trim(),
        category_id: (params.get('category_id') ?? '').trim(),
        tag_id: (params.get('tag_id') ?? '').trim(),
        page: parsePageParam(params.get('page')),
    };

    let controller = null;
    let sequence = 0;
    let tags = [];

    const setView = (view) => {
        Object.entries({
            loading: refs.loading,
            empty: refs.empty,
            status: refs.status,
            list: refs.list,
        }).forEach(([name, element]) => {
            element.hidden = name !== view;
        });
    };

    const setEmpty = (result) => {
        const filtered = current.q !== '' || current.author_id !== '' || current.category_id !== '' || current.tag_id !== '';
        const onLaterPage = current.page > 1 && result.totalPages > 0;
        const showPage = onLaterPage;
        const showFiltered = filtered && !onLaterPage;
        const showDefault = !filtered && !onLaterPage;

        if (refs.emptyTitle) {
            refs.emptyTitle.textContent = showFiltered ? 'No blogs found' : 'No blogs yet';
        }

        if (refs.emptyDescription) {
            refs.emptyDescription.textContent = showPage
                ? 'There are no blogs on this page.'
                : showFiltered
                    ? 'No blogs match your search or filters.'
                    : 'Published posts will appear here. Write the first one to get started.';
        }

        if (refs.emptyDefault) {
            refs.emptyDefault.hidden = !showDefault;
        }

        if (refs.emptyFiltered) {
            refs.emptyFiltered.hidden = !showFiltered;
        }

        if (refs.emptyPage) {
            refs.emptyPage.hidden = !showPage;
            refs.emptyPage.setAttribute('href', pageUrl('/blogs', current, 1));
        }
    };

    const renderTagFilter = () => {
        if (!refs.tagFilter) {
            return;
        }

        refs.tagFilter.replaceChildren();

        if (current.tag_id === '') {
            refs.tagFilter.hidden = true;

            return;
        }

        const tag = tags.find((item) => String(item.id) === current.tag_id);
        const label = tag ? tag.name : `Tag #${current.tag_id}`;
        const clearUrl = pageUrl('/blogs', { ...current, tag_id: '' }, 1);

        const chip = document.createElement('span');
        chip.className = 'active-filter-chip';
        chip.append(document.createTextNode(`Tag: ${label}`));

        const clear = document.createElement('a');
        clear.href = clearUrl;
        clear.setAttribute('aria-label', 'Clear tag filter');
        clear.textContent = '×';
        chip.append(clear);

        refs.tagFilter.append(chip);
        refs.tagFilter.hidden = false;
    };

    const populate = (card, blog) => {
        const categoryWrap = card.querySelector('[data-category-wrap]');
        const categoryBadge = card.querySelector('[data-field="category"]');

        if (blog.category) {
            categoryWrap.hidden = false;
            categoryBadge.textContent = blog.category.name;
        } else {
            categoryWrap.hidden = true;
            categoryBadge.textContent = '';
        }

        const titleLink = card.querySelector('[data-title-link]');
        titleLink.textContent = blog.title ?? 'Untitled blog';
        titleLink.setAttribute('href', `/blogs/${blog.id}`);

        const description = card.querySelector('[data-field="description"]');
        const short = truncate(blog.description ?? '', 90);
        description.textContent = short === '' ? 'No description.' : short;
        description.classList.toggle('blog-card__desc--empty', short === '');

        card.querySelector('[data-field="author"]').textContent = blog.author?.name ?? 'Unknown author';
        card.querySelector('[data-field="date"]').textContent = formatDate(blog.createdAt);
        card.querySelector('[data-edit-link]').setAttribute('href', `/blogs/${blog.id}/edit`);
    };

    const bindDelete = (card, blog) => {
        card.querySelector('[data-delete-link]')?.addEventListener('click', async () => {
            const confirmed = await openConfirm({
                title: 'Delete blog?',
                message: `“${blog.title}” will be moved to Trash and can be restored later.`,
                confirmLabel: 'Delete',
            });

            if (!confirmed) {
                return;
            }

            try {
                await deleteJson(`/ui-api/blogs/${blog.id}`);
                showToast(statusView('BLOG_DELETED'));
                await load();
            } catch (error) {
                showStatusForError(refs.status, error);
            }
        });
    };

    const render = (result) => {
        const items = Array.isArray(result.items) ? result.items : [];

        if (items.length === 0 && current.page > 1 && result.totalPages > 0) {
            window.location.replace(pageUrl('/blogs', current, result.totalPages));
            return;
        }

        setEmpty(result);

        if (items.length === 0) {
            setView('empty');
            refs.count.textContent = '0 blogs';
            renderPagination({ bar: refs.paginationBar, nav: refs.pagination, summary: refs.paginationSummary, basePath: '/blogs', params: current, page: current.page, totalPages: 0, totalItems: 0 });

            return;
        }

        const fragment = document.createDocumentFragment();

        items.forEach((blog) => {
            const card = template.content.firstElementChild?.cloneNode(true);

            if (card) {
                populate(card, blog);
                bindDelete(card, blog);
                fragment.append(card);
            }
        });

        refs.cards.replaceChildren(fragment);
        setView('list');
        refs.count.textContent = pluralize(result.totalItems, 'blog');
        renderPagination({
            bar: refs.paginationBar,
            nav: refs.pagination,
            summary: refs.paginationSummary,
            basePath: '/blogs',
            params: current,
            page: result.currentPage,
            totalPages: result.totalPages,
            totalItems: result.totalItems,
            label: 'blogs',
        });
    };

    const load = async () => {
        const token = ++sequence;
        controller?.abort();
        controller = new AbortController();
        const active = controller;

        refs.panel.setAttribute('aria-busy', 'true');
        hideStatus(refs.status);
        setView('loading');
        refs.count.textContent = 'Loading';

        try {
            const query = new URLSearchParams();

            ['q', 'author_id', 'category_id', 'tag_id'].forEach((key) => {
                if (current[key] !== '') {
                    query.set(key, current[key]);
                }
            });

            if (current.page > 1) {
                query.set('page', String(current.page));
            }

            const suffix = query.toString() ? `?${query}` : '';
            const result = await getJson(`/ui-api/blogs${suffix}`, { signal: active.signal });

            if (token !== sequence) {
                return;
            }

            if (!result || !Array.isArray(result.items)) {
                throw new ApiError('The blog list was not in the expected shape.', { code: 'INVALID_RESPONSE', status: 200 });
            }

            render(result);
        } catch (error) {
            if (error?.name === 'AbortError' || token !== sequence) {
                return;
            }

            refs.count.textContent = 'Unavailable';
            setView('status');
            showStatusForError(refs.status, error);
        } finally {
            if (token === sequence) {
                refs.panel.setAttribute('aria-busy', 'false');
            }
        }
    };

    const fillSelect = (select, placeholder, items, selected) => {
        if (!select) {
            return;
        }

        const fragment = document.createDocumentFragment();
        fragment.append(new Option(placeholder, ''));
        items.forEach((item) => fragment.append(new Option(item.name, String(item.id))));
        select.replaceChildren(fragment);
        select.value = selected;
    };

    const loadFilters = async () => {
        const [authors, categories, tagList] = await Promise.allSettled([
            getJson('/ui-api/users/options'),
            getJson('/ui-api/categories'),
            getJson('/ui-api/tags'),
        ]);

        if (authors.status === 'fulfilled' && Array.isArray(authors.value)) {
            fillSelect(refs.authorSelect, 'All authors', authors.value, current.author_id);
        }

        if (categories.status === 'fulfilled' && Array.isArray(categories.value)) {
            fillSelect(refs.categorySelect, 'All categories', categories.value, current.category_id);
        }

        if (tagList.status === 'fulfilled' && Array.isArray(tagList.value)) {
            tags = tagList.value;
        }

        renderTagFilter();
    };

    refs.retry?.addEventListener('click', () => load());

    loadFilters();
    load();
}
