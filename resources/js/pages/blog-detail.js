import { deleteJson, getJson, postJson } from '../core/api.js';
import { openConfirm } from '../core/dialog.js';
import { hideStatus, showStatusForError } from '../core/feedback.js';
import { clearErrors, setBusy, setFieldErrors } from '../core/form-state.js';
import { commentsHeading, formatDate, formatRelative } from '../core/format.js';
import { statusView } from '../core/status-map.js';
import { showToast } from '../core/toast.js';

const ALLOWED = ['userId', 'body'];

export function initBlogDetail() {
    const root = document.querySelector('[data-blog-detail]');

    if (!root) {
        return;
    }

    const blogId = root.dataset.blogId;

    const refs = {
        panel: root.querySelector('[data-blog-panel]'),
        loading: root.querySelector('[data-blog-loading]'),
        blogStatus: root.querySelector('[data-blog-status]'),
        retry: root.querySelector('[data-retry]'),
        article: root.querySelector('[data-blog-article]'),
        title: root.querySelector('[data-blog-title]'),
        author: root.querySelector('[data-blog-author]'),
        category: root.querySelector('[data-blog-category]'),
        date: root.querySelector('[data-blog-date]'),
        tags: root.querySelector('[data-blog-tags]'),
        body: root.querySelector('[data-blog-body]'),
        commentsSection: root.querySelector('[data-comments-section]'),
        commentsHeading: root.querySelector('[data-comments-heading]'),
        commentsLoading: root.querySelector('[data-comments-loading]'),
        commentsStatus: root.querySelector('[data-comments-status]'),
        commentsRetry: root.querySelector('[data-comments-retry]'),
        commentsList: root.querySelector('[data-comments-list]'),
        commentsEmpty: root.querySelector('[data-comments-empty]'),
        commentFormStatus: root.querySelector('[data-comment-form-status]'),
        commentForm: root.querySelector('[data-comment-form]'),
        commentUser: root.querySelector('#comment-user'),
        commentBody: root.querySelector('#comment-body'),
        charCounter: root.querySelector('[data-char-counter]'),
        submit: root.querySelector('[data-comment-form] [data-submit]'),
        template: root.querySelector('#comment-item-template'),
    };

    if (!refs.panel || !refs.article || !refs.commentForm || !refs.template) {
        return;
    }

    let comments = [];

    const renderBlog = (blog) => {
        refs.title.textContent = blog.title ?? 'Untitled blog';
        document.title = `${blog.title ?? 'Blog'} · MyBlog`;
        refs.author.textContent = blog.author?.name ?? 'Unknown author';
        refs.date.textContent = formatDate(blog.createdAt);

        if (blog.category) {
            refs.category.hidden = false;
            refs.category.textContent = blog.category.name;
        } else {
            refs.category.hidden = true;
            refs.category.textContent = '';
        }

        refs.tags.replaceChildren();

        (blog.tags ?? []).forEach((tag) => {
            const link = document.createElement('a');
            link.className = 'tag-link';
            link.href = `/blogs?tag_id=${tag.id}`;
            link.textContent = tag.name;
            refs.tags.append(link);
        });

        refs.body.innerHTML = blog.body ?? '';
    };

    const renderComments = () => {
        refs.commentsHeading.textContent = commentsHeading(comments.length);
        refs.commentsList.replaceChildren();

        if (comments.length === 0) {
            refs.commentsList.hidden = true;
            refs.commentsEmpty.hidden = false;

            return;
        }

        const fragment = document.createDocumentFragment();

        comments.forEach((comment) => {
            const item = refs.template.content.firstElementChild?.cloneNode(true);

            if (!item) {
                return;
            }

            item.querySelector('[data-field="name"]').textContent = comment.user?.name ?? 'Unknown user';

            const time = item.querySelector('[data-field="time"]');
            time.textContent = formatRelative(comment.createdAt);
            time.setAttribute('datetime', comment.createdAt ?? '');
            time.setAttribute('title', formatDate(comment.createdAt));

            item.querySelector('[data-field="body"]').textContent = comment.body ?? '';

            item.querySelector('[data-delete-comment]')?.addEventListener('click', async () => {
                const confirmed = await openConfirm({
                    title: 'Delete comment?',
                    message: 'This comment will be permanently removed. This cannot be undone.',
                    confirmLabel: 'Delete',
                });

                if (!confirmed) {
                    return;
                }

                try {
                    await deleteJson(`/ui-api/comments/${comment.id}`);
                    comments = comments.filter((entry) => entry.id !== comment.id);
                    renderComments();
                    showToast(statusView('COMMENT_DELETED'));
                } catch (error) {
                    showStatusForError(refs.commentsStatus, error);

                    if (error?.status === 404) {
                        await loadComments();
                    }
                }
            });

            fragment.append(item);
        });

        refs.commentsList.replaceChildren(fragment);
        refs.commentsList.hidden = false;
        refs.commentsEmpty.hidden = true;
    };

    const loadComments = async () => {
        hideStatus(refs.commentsStatus);
        refs.commentsLoading.hidden = false;
        refs.commentsList.hidden = true;
        refs.commentsEmpty.hidden = true;

        try {
            const data = await getJson(`/ui-api/blogs/${encodeURIComponent(blogId)}/comments`);

            if (!Array.isArray(data)) {
                throw new Error('Invalid comments payload');
            }

            comments = data;
            renderComments();
        } catch (error) {
            refs.commentsHeading.textContent = commentsHeading(comments.length);
            showStatusForError(refs.commentsStatus, error);
        } finally {
            refs.commentsLoading.hidden = true;
        }
    };

    const loadOptions = async () => {
        try {
            const users = await getJson('/ui-api/users/options');

            if (!Array.isArray(users)) {
                return;
            }

            const fragment = document.createDocumentFragment();
            fragment.append(new Option('Select user', ''));
            users.forEach((user) => fragment.append(new Option(user.name, String(user.id))));
            refs.commentUser.replaceChildren(fragment);
        } catch (error) {
            showStatusForError(refs.commentFormStatus, error);
        }
    };

    const updateCounter = () => {
        if (!refs.charCounter || !refs.commentBody) {
            return;
        }

        const length = refs.commentBody.value.length;
        refs.charCounter.textContent = `${length} / 1000`;
        refs.charCounter.classList.toggle('char-counter--warn', length >= 900 && length < 1000);
        refs.charCounter.classList.toggle('char-counter--limit', length >= 1000);
    };

    const loadBlog = async () => {
        refs.panel.setAttribute('aria-busy', 'true');
        hideStatus(refs.blogStatus);
        refs.loading.hidden = false;
        refs.article.hidden = true;
        refs.commentsSection.hidden = true;

        try {
            const blog = await getJson(`/ui-api/blogs/${encodeURIComponent(blogId)}`);

            if (!blog || typeof blog !== 'object' || !blog.id) {
                throw new Error('Invalid blog payload');
            }

            renderBlog(blog);
            refs.article.hidden = false;
            refs.commentsSection.hidden = false;
            refs.loading.hidden = true;
            refs.panel.setAttribute('aria-busy', 'false');

            loadComments();
            loadOptions();
        } catch (error) {
            refs.loading.hidden = true;
            showStatusForError(refs.blogStatus, error);
        } finally {
            refs.panel.setAttribute('aria-busy', 'false');
        }
    };

    refs.retry?.addEventListener('click', () => loadBlog());
    refs.commentsRetry?.addEventListener('click', () => loadComments());
    refs.commentBody?.addEventListener('input', updateCounter);

    refs.commentForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearErrors(refs.commentForm);
        hideStatus(refs.commentFormStatus);

        const payload = {
            userId: refs.commentUser.value === '' ? null : Number(refs.commentUser.value),
            body: refs.commentBody.value.trim(),
        };

        const clientErrors = {};

        if (payload.userId === null) {
            clientErrors.userId = 'Commenter is required.';
        }

        if (payload.body === '') {
            clientErrors.body = 'Comment is required.';
        }

        if (Object.keys(clientErrors).length > 0) {
            setFieldErrors(refs.commentForm, clientErrors, ALLOWED);

            return;
        }

        setBusy(refs.submit, true, 'Posting…');

        try {
            const result = await postJson(`/ui-api/blogs/${encodeURIComponent(blogId)}/comments`, payload);
            comments = [result.data, ...comments];
            renderComments();
            refs.commentBody.value = '';
            updateCounter();
            showToast(statusView('COMMENT_POSTED'));
        } catch (error) {
            if (error?.fields && Object.keys(error.fields).length > 0) {
                setFieldErrors(refs.commentForm, error.fields, ALLOWED);
                showToast(statusView('VALIDATION_ERROR', error.status));
            } else {
                showStatusForError(refs.commentFormStatus, error);
            }
        } finally {
            setBusy(refs.submit, false);
        }
    });

    loadBlog();
}
