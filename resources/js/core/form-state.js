export function normalizeFieldKey(key, allowed = []) {
    if (typeof key !== 'string') {
        return '';
    }

    if (allowed.includes(key)) {
        return key;
    }

    const base = key.split('.')[0].split('[')[0];

    return allowed.includes(base) ? base : key;
}

export function firstErrorField(fields, allowed = []) {
    if (!fields || typeof fields !== 'object') {
        return null;
    }

    const keys = Object.keys(fields);

    return keys.length ? normalizeFieldKey(keys[0], allowed) : null;
}

export function clearErrors(form) {
    if (!form) {
        return;
    }

    form.querySelectorAll('[data-field-error]').forEach((element) => {
        element.textContent = '';
        element.hidden = true;
    });

    form.querySelectorAll('[data-field-input]').forEach((input) => {
        input.removeAttribute('aria-invalid');
    });

    form.querySelectorAll('[data-editor-shell]').forEach((shell) => {
        shell.removeAttribute('aria-invalid');
    });
}

export function setFieldErrors(form, fields, allowed = []) {
    clearErrors(form);

    if (!form || !fields || typeof fields !== 'object') {
        return null;
    }

    let first = null;

    Object.entries(fields).forEach(([rawKey, message]) => {
        const key = normalizeFieldKey(rawKey, allowed);

        if (!first) {
            first = key;
        }

        const errorElement = form.querySelector(`[data-field-error="${key}"]`);
        const inputElement = form.querySelector(`[data-field-input="${key}"]`);

        if (errorElement) {
            errorElement.textContent = String(message);
            errorElement.hidden = false;
        }

        if (inputElement) {
            inputElement.setAttribute('aria-invalid', 'true');
        }

        if (key === 'body') {
            form.querySelector('[data-editor-shell]')?.setAttribute('aria-invalid', 'true');
        }
    });

    const firstInput = first ? form.querySelector(`[data-field-input="${first}"]`) : null;
    firstInput?.focus?.();

    return first;
}

export function setBusy(button, busy, busyLabel = 'Working…') {
    if (!button) {
        return;
    }

    const label = button.querySelector('span');

    if (busy) {
        if (!button.dataset.label) {
            button.dataset.label = label?.textContent ?? button.textContent;
        }

        button.disabled = true;
        button.setAttribute('aria-busy', 'true');

        if (label) {
            label.textContent = busyLabel;
        }

        return;
    }

    button.disabled = false;
    button.removeAttribute('aria-busy');

    if (label && button.dataset.label) {
        label.textContent = button.dataset.label;
    }
}
