import test from 'node:test';
import assert from 'node:assert/strict';
import { statusView } from '../../resources/js/core/status-map.js';

test('statusView returns known success and error copy', () => {
    assert.equal(statusView('USER_SAVED').title, 'User saved');
    assert.equal(statusView('USER_SAVED').tone, 'success');
    assert.equal(statusView('BLOG_PUBLISHED').title, 'Blog published');
    assert.equal(statusView('COMMENT_POSTED').title, 'Comment posted');
    assert.equal(statusView('SERVICE_UNAVAILABLE').status, 502);
    assert.equal(statusView('GATEWAY_TIMEOUT').status, 504);
    assert.equal(statusView('SESSION_EXPIRED').status, 419);
});

test('statusView falls back safely for unknown codes', () => {
    const fallback = statusView('SOMETHING_UNKNOWN', 503);
    assert.equal(fallback.title, 'Action not completed');
    assert.equal(fallback.status, 503);
    assert.equal(fallback.badge, 'Error 503');

    const offline = statusView('SOMETHING_UNKNOWN');
    assert.equal(offline.status, null);
    assert.equal(offline.badge, 'Error');
});
