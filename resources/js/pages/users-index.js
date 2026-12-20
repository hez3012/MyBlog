import { ApiError, deleteJson, getJson } from '../core/api.js';
import { openConfirm } from '../core/dialog.js';
import { hideStatus, showStatusForError } from '../core/feedback.js';
import { pluralize } from '../core/format.js';
import { refreshIcons } from '../core/icons.js';
import { renderPagination } from '../core/pagination-view.js';
import { pageUrl, parsePageParam } from '../core/pagination.js';
import { statusView } from '../core/status-map.js';
import { showToast } from '../core/toast.js';

export function initUsersIndex() {
    const root = document.querySelector('[data-users-index]');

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
        tbody: root.querySelector('[data-tbody]'),
        cards: root.querySelector('[data-cards]'),
        count: root.querySelector('[data-count]'),
        retry: root.querySelector('[data-retry]'),
        paginationBar: root.querySelector('[data-pagination-bar]'),
        pagination: root.querySelector('[data-pagination]'),
        paginationSummary: root.querySelector('[data-pagination-summary]'),
        statusSelect: root.querySelector('[data-status-select]'),
    };

    const rowTemplate = root.querySelector('#user-row-template');
    const cardTemplate = root.querySelector('#user-card-template');

    if (!refs.panel || !refs.loading || !refs.empty || !refs.status || !refs.list || !refs.tbody || !refs.cards || !rowTemplate || !cardTemplate) {
        return;
    }

    const params = new URLSearchParams(window.location.search);
    const current = {
        q: (params.get('q') ?? '').trim(),
        status_id: (params.get('status_id') ?? '').trim(),
        page: parsePageParam(params.get('page')),
    };

    let controller = null;
    let sequence = 0;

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
        const filtered = current.q !== '' || current.status_id !== '';
        const onLaterPage = current.page > 1 && result.totalPages > 0;
        const showPage = onLaterPage;
        const showFiltered = filtered && !onLaterPage;
        const showDefault = !filtered && !onLaterPage;

        if (refs.emptyTitle) {
            refs.emptyTitle.textContent = 'No users found';
        }

        if (refs.emptyDescription) {
            refs.emptyDescription.textContent = showPage
                ? 'There are no users on this page.'
                : showFiltered
                    ? 'No users match your search or filters.'
                    : 'Add your first user to get started.';
        }

        if (refs.emptyDefault) {
            refs.emptyDefault.hidden = !showDefault;
        }

        if (refs.emptyFiltered) {
            refs.emptyFiltered.hidden = !showFiltered;
        }

        if (refs.emptyPage) {
            refs.emptyPage.hidden = !showPage;
            refs.emptyPage.setAttribute('href', pageUrl('/users', current, 1));
        }
    };

    const applyStatus = (badge, status) => {
        const name = status && status.name ? status.name : 'No status';
        const key = name.toLowerCase();
        badge.textContent = name;
        badge.classList.toggle('badge--active', key === 'active');
        badge.classList.toggle('badge--inactive', key === 'inactive');
        badge.classList.toggle('badge--muted', key !== 'active' && key !== 'inactive');
    };

    const populate = (node, user) => {
        node.querySelector('[data-field="name"]').textContent = user.name ?? '—';
        node.querySelector('[data-field="email"]').textContent = user.email ?? '—';
        applyStatus(node.querySelector('[data-field="status"]'), user.status);
        node.querySelector('[data-field="blogs"]').textContent = pluralize(user.blogCount, 'post');
        node.querySelectorAll('[data-edit-link]').forEach((edit) => {
            edit.setAttribute('href', `/users/${user.id}/edit`);
        });
    };

    const bindDelete = (node, user) => {
        node.querySelector('[data-delete-link]')?.addEventListener('click', async () => {
            const confirmed = await openConfirm({
                title: 'Delete user?',
                message: `“${user.name}” will be moved to Trash and can be restored later.`,
                confirmLabel: 'Delete',
            });

            if (!confirmed) {
                return;
            }

            try {
                await deleteJson(`/ui-api/users/${user.id}`);
                showToast(statusView('USER_DELETED'));
                await load();
            } catch (error) {
                showStatusForError(refs.status, error);
            }
        });
    };

    const render = (result) => {
        const items = Array.isArray(result.items) ? result.items : [];

        if (items.length === 0 && current.page > 1 && result.totalPages > 0) {
            window.location.replace(pageUrl('/users', current, result.totalPages));
            return;
        }

        setEmpty(result);

        if (items.length === 0) {
            setView('empty');
            refs.count.textContent = '0 users';
            renderPagination({ bar: refs.paginationBar, nav: refs.pagination, summary: refs.paginationSummary, basePath: '/users', params: current, page: current.page, totalPages: 0, totalItems: 0 });

            return;
        }

        const rowFragment = document.createDocumentFragment();
        const cardFragment = document.createDocumentFragment();

        items.forEach((user) => {
            const row = rowTemplate.content.firstElementChild?.cloneNode(true);
            const card = cardTemplate.content.firstElementChild?.cloneNode(true);

            if (row) {
                populate(row, user);
                bindDelete(row, user);
                rowFragment.append(row);
            }

            if (card) {
                populate(card, user);
                bindDelete(card, user);
                cardFragment.append(card);
            }
        });

        refs.tbody.replaceChildren(rowFragment);
        refs.cards.replaceChildren(cardFragment);
        refreshIcons();
        setView('list');
        refs.count.textContent = pluralize(result.totalItems, 'user');
        renderPagination({
            bar: refs.paginationBar,
            nav: refs.pagination,
            summary: refs.paginationSummary,
            basePath: '/users',
            params: current,
            page: result.currentPage,
            totalPages: result.totalPages,
            totalItems: result.totalItems,
            label: 'users',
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

            if (current.q !== '') {
                query.set('q', current.q);
            }

            if (current.status_id !== '') {
                query.set('status_id', current.status_id);
            }

            if (current.page > 1) {
                query.set('page', String(current.page));
            }

            const suffix = query.toString() ? `?${query}` : '';
            const result = await getJson(`/ui-api/users${suffix}`, { signal: active.signal });

            if (token !== sequence) {
                return;
            }

            if (!result || !Array.isArray(result.items)) {
                throw new ApiError('The user list was not in the expected shape.', { code: 'INVALID_RESPONSE', status: 200 });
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

    const loadStatuses = async () => {
        try {
            const statuses = await getJson('/ui-api/statuses');

            if (!Array.isArray(statuses) || !refs.statusSelect) {
                return;
            }

            const fragment = document.createDocumentFragment();
            fragment.append(new Option('All statuses', ''));
            statuses.forEach((status) => fragment.append(new Option(status.name, String(status.id))));
            refs.statusSelect.replaceChildren(fragment);
            refs.statusSelect.value = current.status_id;
        } catch {
        }
    };

    refs.retry?.addEventListener('click', () => load());

    loadStatuses();
    load();
}
