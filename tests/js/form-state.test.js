import test from 'node:test';
import assert from 'node:assert/strict';
import { firstErrorField, normalizeFieldKey } from '../../resources/js/core/form-state.js';

test('normalizeFieldKey maps nested keys to their form field', () => {
    const allowed = ['userId', 'categoryId', 'title', 'description', 'body', 'tagIds'];

    assert.equal(normalizeFieldKey('title', allowed), 'title');
    assert.equal(normalizeFieldKey('tagIds.0', allowed), 'tagIds');
    assert.equal(normalizeFieldKey('tagIds[2]', allowed), 'tagIds');
    assert.equal(normalizeFieldKey('unknown', allowed), 'unknown');
    assert.equal(normalizeFieldKey(null, allowed), '');
});

test('firstErrorField returns the first normalized key', () => {
    const allowed = ['userId', 'title', 'body', 'tagIds'];

    assert.equal(firstErrorField({ 'tagIds.0': 'Bad tag', title: 'Required' }, allowed), 'tagIds');
    assert.equal(firstErrorField({ title: 'Required', body: 'Required' }, allowed), 'title');
    assert.equal(firstErrorField({}, allowed), null);
    assert.equal(firstErrorField(null, allowed), null);
});
