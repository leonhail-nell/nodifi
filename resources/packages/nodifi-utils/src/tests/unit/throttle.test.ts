import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { throttle } from '../../throttle';

describe('throttle', () => {
  beforeEach(() => {
    vi.useFakeTimers();
  });

  afterEach(() => {
    vi.useRealTimers();
  });

  it('should execute the function immediately on first call', () => {
    const fn = vi.fn();
    const throttled = throttle(fn, 1_000);

    throttled();

    expect(fn).toHaveBeenCalledTimes(1);
  });

  it('should ignore calls during the delay period', () => {
    const fn = vi.fn();
    const throttled = throttle(fn, 1_000);

    throttled();
    throttled();
    throttled();

    expect(fn).toHaveBeenCalledTimes(1);
  });

  it('should allow a new call after the delay expires', () => {
    const fn = vi.fn();
    const throttled = throttle(fn, 1_000);

    throttled();
    expect(fn).toHaveBeenCalledTimes(1);

    vi.advanceTimersByTime(1_000);

    throttled();
    expect(fn).toHaveBeenCalledTimes(2);
  });
});
