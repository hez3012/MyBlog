export class ApiError extends Error {
    constructor(message, { code = 'REQUEST_FAILED', status = 0, fields = null, cause = null } = {}) {
        super(message, cause ? { cause } : undefined);
        this.name = 'ApiError';
        this.code = code;
        this.status = status;
        this.fields = fields;
    }
}

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

async function parseResponse(response) {
    let raw = '';

    try {
        raw = await response.text();
    } catch (error) {
        throw new ApiError('The server returned an unreadable response.', {
            code: 'INVALID_RESPONSE',
            status: response.status,
            cause: error,
        });
    }

    let payload = null;

    if (raw.trim() !== '') {
        try {
            payload = JSON.parse(raw);
        } catch {
            if (response.ok) {
                throw new ApiError('The server returned an unexpected response.', {
                    code: 'INVALID_RESPONSE',
                    status: response.status,
                });
            }
        }
    }

    if (!response.ok) {
        const envelope = payload && typeof payload === 'object' ? payload.error : null;
        const detail = envelope && typeof envelope === 'object' ? envelope : {};
        let code = typeof detail.code === 'string' && detail.code !== '' ? detail.code : 'REQUEST_FAILED';

        if (response.status === 419 && code === 'REQUEST_FAILED') {
            code = 'SESSION_EXPIRED';
        }

        throw new ApiError('The request could not be completed.', {
            code,
            status: response.status,
            fields: detail.fields && typeof detail.fields === 'object' ? detail.fields : null,
        });
    }

    return payload;
}

function requireData(payload, status) {
    if (
        payload === null
        || typeof payload !== 'object'
        || !Object.prototype.hasOwnProperty.call(payload, 'data')
        || payload.data === null
        || payload.data === undefined
    ) {
        throw new ApiError('The server returned an unexpected response.', {
            code: 'INVALID_RESPONSE',
            status,
        });
    }

    return payload.data;
}

async function request(method, path, body, { signal } = {}) {
    const headers = {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    };

    if (method !== 'GET') {
        headers['X-CSRF-TOKEN'] = csrfToken();
    }

    if (body !== undefined) {
        headers['Content-Type'] = 'application/json';
    }

    let response;

    try {
        response = await fetch(path, {
            method,
            headers,
            credentials: 'same-origin',
            cache: 'no-store',
            body: body === undefined ? undefined : JSON.stringify(body),
            signal,
        });
    } catch (error) {
        if (error instanceof DOMException && error.name === 'AbortError') {
            throw error;
        }

        throw new ApiError('MyBlog could not be reached.', {
            code: 'NETWORK_ERROR',
            status: 0,
            cause: error,
        });
    }

    return parseResponse(response);
}

export async function getJson(path, { signal } = {}) {
    const payload = await request('GET', path, undefined, { signal });

    return requireData(payload, 200);
}

export async function postJson(path, body, { signal } = {}) {
    const payload = await request('POST', path, body, { signal });

    return { status: 201, data: requireData(payload, 201) };
}

export async function putJson(path, body, { signal } = {}) {
    const payload = await request('PUT', path, body, { signal });

    return { status: 200, data: requireData(payload, 200) };
}

export async function postActionJson(path, { signal } = {}) {
    const payload = await request('POST', path, undefined, { signal });

    return { status: 200, data: requireData(payload, 200) };
}

export async function deleteJson(path, { signal } = {}) {
    let response;

    try {
        response = await fetch(path, {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken(),
            },
            credentials: 'same-origin',
            cache: 'no-store',
            signal,
        });
    } catch (error) {
        if (error instanceof DOMException && error.name === 'AbortError') {
            throw error;
        }

        throw new ApiError('MyBlog could not be reached.', {
            code: 'NETWORK_ERROR',
            status: 0,
            cause: error,
        });
    }

    if (response.status === 204) {
        return { status: 204 };
    }

    await parseResponse(response);

    throw new ApiError('The server returned an unexpected response.', {
        code: 'INVALID_RESPONSE',
        status: response.status,
    });
}
