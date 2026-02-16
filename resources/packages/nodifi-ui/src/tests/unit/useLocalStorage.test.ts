import { act, renderHook } from '@testing-library/react';
import { beforeEach, describe, expect, it } from 'vitest';
import { useLocalStorage } from '../../hooks';

describe('useLocalStorage hook', () => {
  beforeEach(() => {
    localStorage.clear();
  });

  it('should return the initial value when nothing is stored', () => {
    const { result } = renderHook(() => useLocalStorage('test-key', true));

    expect(result.current[0]).toBe(true);
  });

  it('should return the stored value when one exists in localStorage', () => {
    localStorage.setItem('test-key', JSON.stringify(false));

    const { result } = renderHook(() => useLocalStorage('test-key', true));

    expect(result.current[0]).toBe(false);
  });

  it('should not write the initial value to localStorage on mount', () => {
    renderHook(() => useLocalStorage('test-key', true));

    expect(localStorage.getItem('test-key')).toBeNull();
  });

  it('should write to localStorage when setState is called', () => {
    const { result } = renderHook(() => useLocalStorage('test-key', true));

    act(() => {
      result.current[1](false);
    });

    expect(result.current[0]).toBe(false);
    expect(localStorage.getItem('test-key')).toBe(JSON.stringify(false));
  });

  it('should remove the localStorage entry and reset to initial value when setState is called with null', () => {
    localStorage.setItem('test-key', JSON.stringify(false));

    const { result } = renderHook(() => useLocalStorage('test-key', true));

    act(() => {
      result.current[1](null);
    });

    expect(result.current[0]).toBe(true);
    expect(localStorage.getItem('test-key')).toBeNull();
  });

  it('should remove the localStorage entry and reset to initial value when setState is called with undefined', () => {
    localStorage.setItem('test-key', JSON.stringify('stored'));

    const { result } = renderHook(() => useLocalStorage('test-key', 'default'));

    act(() => {
      result.current[1](undefined);
    });

    expect(result.current[0]).toBe('default');
    expect(localStorage.getItem('test-key')).toBeNull();
  });

  it('should work with string values', () => {
    const { result } = renderHook(() => useLocalStorage('test-key', 'hello'));

    expect(result.current[0]).toBe('hello');

    act(() => {
      result.current[1]('world');
    });

    expect(result.current[0]).toBe('world');
    expect(localStorage.getItem('test-key')).toBe(JSON.stringify('world'));
  });

  it('should work with object values', () => {
    const initial = { name: 'test', count: 0 };

    const { result } = renderHook(() => useLocalStorage('test-key', initial));

    expect(result.current[0]).toEqual(initial);

    const updated = { name: 'updated', count: 1 };

    act(() => {
      result.current[1](updated);
    });

    expect(result.current[0]).toEqual(updated);
    expect(localStorage.getItem('test-key')).toBe(JSON.stringify(updated));
  });

  it('should read persisted value across hook instances', () => {
    const { result: first } = renderHook(() => useLocalStorage('test-key', true));

    act(() => {
      first.current[1](false);
    });

    const { result: second } = renderHook(() => useLocalStorage('test-key', true));

    expect(second.current[0]).toBe(false);
  });
});
