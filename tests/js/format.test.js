import test from 'node:test';
import assert from 'node:assert/strict';
import { commentsHeading, formatCount, formatDate, formatRelative, pluralize, truncate } from '../../resources/js/core/format.js';

test('formatDate renders a readable date without timezone drift', () => {
    assert.equal(formatDate('2026-12-03T09:00:00'), 'Dec 3, 2026');
    assert.equal(formatDate('2026-01-01'), 'Jan 1, 2026');
    assert.equal(formatDate('not-a-date'), '—');
    assert.equal(formatDate(null), '—');
});

test('formatRelative describes elapsed time', () => {
    const now = Date.parse('2026-12-20T12:00:00');
    assert.equal(formatRelative('2026-12-20T11:59:40', now), 'just now');
    assert.equal(formatRelative('2026-12-20T11:55:00', now), '5 minutes ago');
    assert.equal(formatRelative('2026-12-20T10:00:00', now), '2 hours ago');
    assert.equal(formatRelative('2026-12-18T12:00:00', now), '2 days ago');
    assert.equal(formatRelative('2026-10-20T12:00:00', now), '2 months ago');
    assert.equal(formatRelative('2025-12-20T12:00:00', now), '1 year ago');
    assert.equal(formatRelative(null, now), '—');
});

test('truncate cuts descriptions near 90 characters on a word boundary', () => {
    assert.equal(truncate('Short description', 90), 'Short description');
    const long = 'Paliwanag ng hasMany at belongsTo gamit ang User at Blog para sa mga bagong developer na gustong matuto.';
    const short = truncate(long, 90);
    assert.ok(short.length <= 90);
    assert.ok(short.endsWith('…'));
    assert.ok(!short.includes('  '));
    assert.equal(truncate(null, 90), '');
});

test('pluralize and counters use the right labels', () => {
    assert.equal(pluralize(0, 'post'), '0 posts');
    assert.equal(pluralize(1, 'post'), '1 post');
    assert.equal(pluralize(2, 'post'), '2 posts');
    assert.equal(pluralize(1200, 'user'), '1,200 users');
    assert.equal(commentsHeading(3), 'Comments (3)');
    assert.equal(formatCount(42), '42');
    assert.equal(formatCount('nope'), '—');
});
