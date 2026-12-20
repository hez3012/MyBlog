import test from 'node:test';
import assert from 'node:assert/strict';
import { MAX_TOASTS, TOAST_DURATION_MS, overflowCount, progressPercent, remainingMs } from '../../resources/js/core/toast-timer.js';

test('toast timing helpers are bounded', () => {
    assert.equal(TOAST_DURATION_MS, 7000);
    assert.equal(MAX_TOASTS, 3);
    assert.equal(remainingMs(1000, 1000), 7000);
    assert.equal(remainingMs(1000, 4500), 3500);
    assert.equal(remainingMs(1000, 99999), 0);
    assert.equal(remainingMs(5000, 4000), 7000);
    assert.equal(overflowCount(0), 0);
    assert.equal(overflowCount(3), 1);
    assert.equal(overflowCount(5), 3);
    assert.equal(progressPercent(3500), 50);
    assert.equal(progressPercent(0), 0);
});
