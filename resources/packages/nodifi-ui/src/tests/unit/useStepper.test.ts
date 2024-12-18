import { useStepper } from '@/hooks';
import { act, renderHook } from '@testing-library/react';
import { describe, expect, it } from 'vitest';

describe('useStepper', () => {
  const steps = {
    step1: {
      name: 'User Details',
      isValid: () => undefined,
    },
    step2: {
      name: 'Address Details',
      isValid: () => undefined,
    },
    step3: {
      name: 'Confirmation',
      isValid: () => undefined,
    },
  };

  it('should start on step 1', () => {
    const { result } = renderHook(() => useStepper(steps));

    expect(result.current.index).toBe(0);
    expect(result.current.current.name).toEqual(steps.step1.name);
    expect(result.current.current.isValid).toBeTypeOf('function');
    expect(result.current.isFirst).toBe(true);
  });

  it('can increment step', () => {
    const { result } = renderHook(() => useStepper(steps));

    act(() => {
      result.current.goToNext();
    });

    expect(result.current.index).toBe(1);
    expect(result.current.current.name).toEqual(steps.step2.name);

    act(() => {
      result.current.goToNext();
    });

    expect(result.current.index).toBe(2);
    expect(result.current.current.name).toEqual(steps.step3.name);
  });

  it('cannot increment past last step', () => {
    const { result } = renderHook(() => useStepper(steps));

    act(() => {
      result.current.goToNext();
    });

    act(() => {
      result.current.goToNext();
    });

    act(() => {
      result.current.goToNext();
    });

    expect(result.current.index).toBe(2);
    expect(result.current.isLast).toBe(true);
  });

  it('cannot decrement past first step', () => {
    const { result } = renderHook(() => useStepper(steps));

    act(() => {
      result.current.goToPrevious();
    });

    expect(result.current.index).toBe(0);
    expect(result.current.isFirst).toBe(true);
  });

  it('returns name of next step', () => {
    const { result } = renderHook(() => useStepper(steps));

    act(() => {
      result.current.next;
    });

    expect(result.current.next).toBe('step2');
  });

  it('returns undefined if no next step', () => {
    const { result } = renderHook(() => useStepper(steps));

    act(() => {
      result.current.goToNext();
    });
    act(() => {
      result.current.goToNext();
    });
    act(() => {
      result.current.goToNext();
    });

    expect(result.current.next).toBe(undefined);
  });

  it('returns undefined if no previous step', () => {
    const { result } = renderHook(() => useStepper(steps));

    expect(result.current.previous).toBe(undefined);
  });

  it('returns name of next step', () => {
    const { result } = renderHook(() => useStepper(steps));

    act(() => {
      result.current.goToNext();
    });

    expect(result.current.previous).toBe('step1');
  });

  it("gets a step by it's name", () => {
    const { result } = renderHook(() => useStepper(steps));

    expect(result.current.getStep('step2')?.name).toBe(steps.step2.name);
  });

  it("goes to a step by it's name", () => {
    const { result } = renderHook(() => useStepper(steps));

    act(() => {
      result.current.goTo('step3');
    });

    expect(result.current.index).toBe(2);
  });

  it("checks the current step by it's name", () => {
    const { result } = renderHook(() => useStepper(steps));

    act(() => {
      result.current.goTo('step2');
    });

    expect(result.current.isCurrent('step2')).toBe(true);

    act(() => {
      result.current.goTo('step3');
    });

    expect(result.current.isCurrent('step2')).toBe(false);
  });
});
