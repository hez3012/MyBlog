import { ApiError, getJson, postJson, putJson } from '../core/api.js';
import { setPendingToast, showStatusForError, hideStatus } from '../core/feedback.js';
import { clearErrors, setBusy, setFieldErrors } from '../core/form-state.js';
import { statusView } from '../core/status-map.js';
import { showToast } from '../core/toast.js';

const ALLOWED = ['name', 'email', 'statusId'];
const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

export function initUserForm() {
    const root = document.querySelector('[data-user-form]');

    if (!root) {
        return;
    }

    const form = root.querySelector('[data-user-form-element]');
    const submit = form?.querySelector('[data-submit]');
    const formStatus = root.querySelector('[data-form-status]');
    const loadStatus = root.querySelector('[data-load-status]');
    const retry = root.querySelector('[data-retry]');
    const mode = root.dataset.mode === 'edit' ? 'edit' : 'create';
    const userId = root.dataset.userId ?? '';

    if (!form || !submit) {
        return;
    }

    const fields = {
        name: form.querySelector('[data-field-input="name"]'),
        email: form.querySelector('[data-field-input="email"]'),
        statusId: form.querySelector('[data-field-input="statusId"]'),
    };

    let loaded = false;

    const setFormDisabled = (disabled) => {
        Array.from(form.elements).forEach((element) => {
            if (element !== submit) {
                element.disabled = disabled;
            }
        });

        submit.disabled = disabled;
    };

    const setStatusOptions = (statuses, selectedId = '') => {
        if (!fields.statusId) {
            return;
        }

        const fragment = document.createDocumentFragment();
        fragment.append(new Option('No status', ''));
        statuses.forEach((status) => fragment.append(new Option(status.name, String(status.id))));
        fields.statusId.replaceChildren(fragment);
        fields.statusId.value = selectedId;
    };

    const fill = (user) => {
        fields.name.value = user.name ?? '';
        fields.email.value = user.email ?? '';
        fields.statusId.value = user.status?.id ? String(user.status.id) : '';
    };

    const load = async () => {
        loaded = false;
        setFormDisabled(true);
        hideStatus(formStatus);
        hideStatus(loadStatus);

        try {
            const [statuses, user] = await Promise.all([
                getJson('/ui-api/statuses'),
                mode === 'edit' ? getJson(`/ui-api/users/${encodeURIComponent(userId)}`) : Promise.resolve(null),
            ]);

            if (!Array.isArray(statuses)) {
                throw new ApiError('Statuses were not in the expected shape.', { code: 'INVALID_RESPONSE', status: 200 });
            }

            setStatusOptions(statuses, mode === 'edit' && user?.status?.id ? String(user.status.id) : '');

            if (mode === 'edit' && user) {
                fill(user);
            }

            loaded = true;
            setFormDisabled(false);
        } catch (error) {
            setFormDisabled(true);
            showStatusForError(loadStatus, error);
        }
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (!loaded) {
            return;
        }

        clearErrors(form);
        hideStatus(formStatus);

        const payload = {
            name: fields.name.value.trim(),
            email: fields.email.value.trim(),
            statusId: fields.statusId.value === '' ? null : Number(fields.statusId.value),
        };

        const clientErrors = {};

        if (payload.name === '') {
            clientErrors.name = 'Name is required.';
        }

        if (payload.email === '') {
            clientErrors.email = 'Email is required.';
        } else if (!EMAIL_PATTERN.test(payload.email)) {
            clientErrors.email = 'Email must be a valid email address.';
        }

        if (Object.keys(clientErrors).length > 0) {
            setFieldErrors(form, clientErrors, ALLOWED);

            return;
        }

        setBusy(submit, true, 'Saving…');

        try {
            if (mode === 'edit') {
                await putJson(`/ui-api/users/${encodeURIComponent(userId)}`, payload);
                setPendingToast({ code: 'USER_UPDATED' });
            } else {
                await postJson('/ui-api/users', payload);
                setPendingToast({ code: 'USER_SAVED' });
            }

            window.location.assign('/users');
        } catch (error) {
            setBusy(submit, false);

            if (error instanceof ApiError && error.fields && Object.keys(error.fields).length > 0) {
                setFieldErrors(form, error.fields, ALLOWED);
                showToast(statusView(error.code === 'CONFLICT' ? 'CONFLICT' : 'VALIDATION_ERROR', error.status));

                return;
            }

            showStatusForError(formStatus, error);
        }
    });

    retry?.addEventListener('click', () => load());
    load();
}
