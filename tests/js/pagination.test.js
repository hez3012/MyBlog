import test from 'node:test';
import assert from 'node:assert/strict';
import { buildPageItems, pageUrl, parsePageParam } from '../../resources/js/core/pagination.js';

test('buildPageItems lists every page when there are seven or fewer', () => {
    assert.deepEqual(buildPageItems(1, 0), []);
    assert.deepEqual(buildPageItems(1, 1), [1]);
    assert.deepEqual(buildPageItems(3, 5), [1, 2, 3, 4, 5]);
});

test('buildPageItems adds ellipses around a middle page', () => {
    assert.deepEqual(buildPageItems(5, 10), [1, 'ellipsis', 4, 5, 6, 'ellipsis', 10]);
    assert.deepEqual(buildPageItems(1, 12), [1, 2, 3, 4, 'ellipsis', 12]);
    assert.deepEqual(buildPageItems(12, 12), [1, 'ellipsis', 9, 10, 11, 12]);
});

test('pageUrl keeps filters and omits the default page', () => {
    assert.equal(pageUrl('/users', { q: 'mar', status_id: '1', page: 1 }, 1), '/users?q=mar&status_id=1');
    assert.equal(pageUrl('/users', { q: 'mar', status_id: '', page: 1 }, 2), '/users?q=mar&page=2');
    assert.equal(pageUrl('/blogs', { q: '', author_id: '', category_id: '', tag_id: '' }, 1), '/blogs');
    assert.equal(pageUrl('/blogs', { tag_id: '5', page: 3 }, 2), '/blogs?tag_id=5&page=2');
});

test('parsePageParam accepts only positive whole numbers', () => {
    assert.equal(parsePageParam('1'), 1);
    assert.equal(parsePageParam(' 12 '), 12);
    assert.equal(parsePageParam('0'), 1);
    assert.equal(parsePageParam('-3'), 1);
    assert.equal(parsePageParam('2.5'), 1);
    assert.equal(parsePageParam('2abc'), 1);
    assert.equal(parsePageParam(''), 1);
    assert.equal(parsePageParam(null), 1);
    assert.equal(parsePageParam('99999999999999999999'), 1);
});
