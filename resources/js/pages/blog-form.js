import Quill from 'quill';
import 'quill/dist/quill.snow.css';
import { ApiError, getJson, postJson, putJson } from '../core/api.js';
import { setPendingToast, showStatusForError, hideStatus } from '../core/feedback.js';
import { clearErrors, setBusy, setFieldErrors } from '../core/form-state.js';
import { refreshIcons } from '../core/icons.js';
import { statusView } from '../core/status-map.js';
import { showToast } from '../core/toast.js';

const ALLOWED = ['userId', 'categoryId', 'title', 'description', 'body', 'tagIds'];

export function initBlogForm() {
    const root = document.querySelector('[data-blog-form]');

    if (!root) {
        return;
    }

    const form = root.querySelector('[data-blog-form-element]');
    const submit = form?.querySelector('[data-submit]');
    const formStatus = root.querySelector('[data-form-status]');
    const loadStatus = root.querySelector('[data-load-status]');
    const retry = root.querySelector('[data-retry]');
    const mode = root.dataset.mode === 'edit' ? 'edit' : 'create';
    const blogId = root.dataset.blogId ?? '';

    if (!form || !submit) {
        return;
    }

    const fields = {
        userId: form.querySelector('[data-field-input="userId"]'),
        categoryId: form.querySelector('[data-field-input="categoryId"]'),
        title: form.querySelector('[data-field-input="title"]'),
        description: form.querySelector('[data-field-input="description"]'),
    };
    const tagOptions = form.querySelector('[data-tag-options]');
    const authorHint = form.querySelector('[data-author-hint]');
    const editorElement = form.querySelector('[data-editor]');
    const toolbarElement = form.querySelector('#blog-editor-toolbar');

    let quill = null;
    let loaded = false;

    const setFormDisabled = (disabled) => {
        Array.from(form.elements).forEach((element) => {
            if (element !== submit) {
                element.disabled = disabled;
            }
        });

        submit.disabled = disabled;
    };

    const fillSelect = (select, placeholder, items, selected) => {
        const fragment = document.createDocumentFragment();
        fragment.append(new Option(placeholder, ''));
        items.forEach((item) => fragment.append(new Option(item.name, String(item.id))));
        select.replaceChildren(fragment);
        select.value = selected;
    };

    const renderTags = (tags, selectedIds) => {
        if (!tagOptions) {
            return;
        }

        const selected = new Set((selectedIds ?? []).map(String));
        const fragment = document.createDocumentFragment();

        tags.forEach((tag) => {
            const label = document.createElement('label');
            label.className = 'tag-option';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.name = 'tagIds';
            checkbox.value = String(tag.id);
            checkbox.checked = selected.has(String(tag.id));

            const text = document.createElement('span');
            text.textContent = tag.name;

            label.append(checkbox, text);
            fragment.append(label);
        });

        tagOptions.replaceChildren(fragment);
    };

    const setupEditor = (initialBody = '') => {
        if (quill || !editorElement) {
            return;
        }

        quill = new Quill(editorElement, {
            theme: 'snow',
            placeholder: 'Write your blog…',
            modules: {
                toolbar: toolbarElement ?? undefined,
            },
            formats: ['bold', 'italic', 'strike', 'link', 'header', 'blockquote', 'list'],
        });

        toolbarElement?.querySelector('.ql-undo')?.addEventListener('click', () => quill.history.undo());
        toolbarElement?.querySelector('.ql-redo')?.addEventListener('click', () => quill.history.redo());

        if (initialBody) {
            quill.setContents(quill.clipboard.convert({ html: initialBody }));
        }

        refreshIcons();
    };

    const bodyHtml = () => (typeof quill.getSemanticHTML === 'function' ? quill.getSemanticHTML() : quill.root.innerHTML);

    const load = async () => {
        loaded = false;
        setFormDisabled(true);
        hideStatus(formStatus);
        hideStatus(loadStatus);

        try {
            const [users, categories, tags, blog] = await Promise.all([
                getJson('/ui-api/users/options'),
                getJson('/ui-api/categories'),
                getJson('/ui-api/tags'),
                mode === 'edit' ? getJson(`/ui-api/blogs/${encodeURIComponent(blogId)}`) : Promise.resolve(null),
            ]);

            if (!Array.isArray(users) || !Array.isArray(categories) || !Array.isArray(tags)) {
                throw new ApiError('Blog form options were not in the expected shape.', { code: 'INVALID_RESPONSE', status: 200 });
            }

            const authorId = blog?.author?.id ? String(blog.author.id) : '';
            const authorExists = users.some((user) => String(user.id) === authorId);

            fillSelect(fields.userId, 'Select author', users, authorExists ? authorId : '');

            if (authorHint) {
                if (mode === 'edit' && authorId !== '' && !authorExists) {
                    authorHint.textContent = 'The current author is in Trash. Choose another active author to save.';
                    authorHint.classList.add('form-hint-warn');
                } else {
                    authorHint.textContent = 'Required. Only active users are listed.';
                    authorHint.classList.remove('form-hint-warn');
                }
            }

            fillSelect(fields.categoryId, 'No category', categories, blog?.category?.id ? String(blog.category.id) : '');
            renderTags(tags, blog?.tags?.map((tag) => tag.id) ?? []);
            fields.title.value = blog?.title ?? '';
            fields.description.value = blog?.description ?? '';

            setupEditor(blog?.body ?? '');

            loaded = true;
            setFormDisabled(false);
        } catch (error) {
            setFormDisabled(true);
            showStatusForError(loadStatus, error);
        }
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (!loaded || !quill) {
            return;
        }

        clearErrors(form);
        hideStatus(formStatus);

        const checkedTags = Array.from(form.querySelectorAll('input[name="tagIds"]:checked')).map((input) => Number(input.value));
        const payload = {
            userId: fields.userId.value === '' ? null : Number(fields.userId.value),
            categoryId: fields.categoryId.value === '' ? null : Number(fields.categoryId.value),
            title: fields.title.value.trim(),
            description: fields.description.value.trim() === '' ? null : fields.description.value.trim(),
            body: bodyHtml(),
            tagIds: checkedTags,
        };

        const clientErrors = {};

        if (payload.userId === null) {
            clientErrors.userId = 'Author is required.';
        }

        if (payload.title === '') {
            clientErrors.title = 'Title is required.';
        }

        if (quill.getText().trim() === '') {
            clientErrors.body = 'Body is required.';
        }

        if (Object.keys(clientErrors).length > 0) {
            setFieldErrors(form, clientErrors, ALLOWED);

            return;
        }

        setBusy(submit, true, 'Saving…');

        try {
            let saved;

            if (mode === 'edit') {
                saved = (await putJson(`/ui-api/blogs/${encodeURIComponent(blogId)}`, payload)).data;
                setPendingToast({ code: 'BLOG_UPDATED' });
            } else {
                saved = (await postJson('/ui-api/blogs', payload)).data;
                setPendingToast({ code: 'BLOG_PUBLISHED' });
            }

            window.location.assign(`/blogs/${saved.id}`);
        } catch (error) {
            setBusy(submit, false);

            if (error instanceof ApiError && error.fields && Object.keys(error.fields).length > 0) {
                setFieldErrors(form, error.fields, ALLOWED);
                showToast(statusView(error.code, error.status));

                return;
            }

            showStatusForError(formStatus, error);
        }
    });

    retry?.addEventListener('click', () => load());
    load();
}
