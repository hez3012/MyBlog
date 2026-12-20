import { deleteJson, getJson, postActionJson } from '../core/api.js';
import { openConfirm } from '../core/dialog.js';
import { hideStatus, showStatusForError } from '../core/feedback.js';
import { formatRelative, pluralize } from '../core/format.js';
import { statusView } from '../core/status-map.js';
import { showToast } from '../core/toast.js';

export function initTrash() {
    const root = document.querySelector('[data-trash-index]');

    if (!root) {
        return;
    }

    const section = (prefix, templateId) => ({
        panel: root.querySelector(`[data-${prefix}-panel]`),
        loading: root.querySelector(`[data-${prefix}-loading]`),
        empty: root.querySelector(`[data-${prefix}-empty]`),
        status: root.querySelector(`[data-${prefix}-status]`),
        list: root.querySelector(`[data-${prefix}-list]`),
        count: root.querySelector(`[data-${prefix}-count]`),
        retry: root.querySelector(`[data-${prefix}-retry]`),
        template: root.querySelector(templateId),
    });

    const users = section('users', '#trash-user-template');
    const blogs = section('blogs', '#trash-blog-template');

    const setView = (refs, view) => {
        refs.loading.hidden = view !== 'loading';
        refs.empty.hidden = view !== 'empty';
        refs.status.hidden = view !== 'status';
        refs.list.hidden = view !== 'list';
    };

    const loadSection = async (refs, path, label, renderItem) => {
        refs.panel.setAttribute('aria-busy', 'true');
        hideStatus(refs.status);
        setView(refs, 'loading');
        refs.count.textContent = 'Loading';

        try {
            const items = await getJson(path);

            if (!Array.isArray(items)) {
                throw new Error('Invalid trash payload');
            }

            refs.count.textContent = pluralize(items.length, label);

            if (items.length === 0) {
                setView(refs, 'empty');

                return;
            }

            const fragment = document.createDocumentFragment();
            items.forEach((item) => {
                const node = refs.template.content.firstElementChild?.cloneNode(true);

                if (node) {
                    renderItem(node, item);
                    fragment.append(node);
                }
            });

            refs.list.replaceChildren(fragment);
            setView(refs, 'list');
        } catch (error) {
            refs.count.textContent = 'Unavailable';
            setView(refs, 'status');
            showStatusForError(refs.status, error);
        } finally {
            refs.panel.setAttribute('aria-busy', 'false');
        }
    };

    let busy = false;

    const reloadAll = () => Promise.allSettled([loadUsers(), loadBlogs()]);

    const handleAction = async (refs, action, toastCode) => {
        if (busy) {
            return;
        }

        busy = true;
        let failure = null;

        try {
            await action();
            showToast(statusView(toastCode));
        } catch (error) {
            failure = error;
        }

        try {
            await reloadAll();
        } finally {
            busy = false;
        }

        if (failure) {
            showStatusForError(refs.status, failure);
        }
    };

    const bindUser = (node, user) => {
        node.querySelector('[data-field="name"]').textContent = user.name ?? '—';
        node.querySelector('[data-field="deleted"]').textContent = `Deleted ${formatRelative(user.deletedAt)}`;

        node.querySelector('[data-restore]')?.addEventListener('click', () => {
            handleAction(users, () => postActionJson(`/ui-api/trash/users/${user.id}/restore`), 'USER_RESTORED');
        });

        node.querySelector('[data-delete-forever]')?.addEventListener('click', async () => {
            const confirmed = await openConfirm({
                title: 'Delete user forever?',
                message: `This will permanently remove ${user.name} and all of their blogs and comments. This cannot be undone.`,
                confirmLabel: 'Delete forever',
            });

            if (!confirmed) {
                return;
            }

            handleAction(users, () => deleteJson(`/ui-api/trash/users/${user.id}`), 'USER_PURGED');
        });
    };

    const bindBlog = (node, blog) => {
        node.querySelector('[data-field="title"]').textContent = blog.title ?? 'Untitled blog';
        node.querySelector('[data-field="deleted"]').textContent = `by ${blog.author?.name ?? 'Unknown author'} · Deleted ${formatRelative(blog.deletedAt)}`;

        node.querySelector('[data-restore]')?.addEventListener('click', () => {
            handleAction(blogs, () => postActionJson(`/ui-api/trash/blogs/${blog.id}/restore`), 'BLOG_RESTORED');
        });

        node.querySelector('[data-delete-forever]')?.addEventListener('click', async () => {
            const confirmed = await openConfirm({
                title: 'Delete blog forever?',
                message: `This will permanently remove “${blog.title}” along with its comments and tag links. This cannot be undone.`,
                confirmLabel: 'Delete forever',
            });

            if (!confirmed) {
                return;
            }

            handleAction(blogs, () => deleteJson(`/ui-api/trash/blogs/${blog.id}`), 'BLOG_PURGED');
        });
    };

    const loadUsers = () => loadSection(users, '/ui-api/trash/users', 'user', bindUser);
    const loadBlogs = () => loadSection(blogs, '/ui-api/trash/blogs', 'blog', bindBlog);

    users.retry?.addEventListener('click', () => loadUsers());
    blogs.retry?.addEventListener('click', () => loadBlogs());

    reloadAll();
}
