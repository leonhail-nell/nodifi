import { useCallback, useMemo, useState } from 'react';

// Create a stepper that tracks the steps and current step position.
// IMPORTANT: Ensure all steps have the same structure to allow Typescript to infer the keys & values.
//
// Example usage of stepper:
//
// const stepper = useStepper{{
//   step1: {
//     name: 'User Details',
//     isValid: () => undefined,
//     shouldSkip: false, // Optional: set to true to exclude step from index
//   },
//   step2: {
//     name: 'Address Details',
//     isValid: () => undefined,
//     shouldSkip: someCondition, // Steps with shouldSkip: true are filtered out
//   },
//   step3: {
//     name: 'Confirmation',
//     isValid: () => undefined,
//   },
// });

type StepName<T> = Extract<keyof T, string>;
type StepValue<T> = T[StepName<T>];

export interface StepConfig {
  shouldSkip?: boolean;
  [key: string]: unknown;
}

export interface UseStepperReturn<T extends Record<string, unknown>> {
  /** Index of the current step. */
  index: number;

  /** Current step */
  current: StepValue<T>;

  /** Is the stepper on the first step. */
  isFirst: boolean;

  /** Is the stepper on the last step. */
  isLast: boolean;

  /** Is the stepper on the step. */
  isCurrent: (step: StepName<T>) => boolean;

  /** Get a step by its name. */
  getStep: (step: StepName<T>) => StepValue<T> | undefined;

  /** Go to a step by its name */
  goTo: (step: StepName<T>) => void;

  /** Go to the next step. Does nothing if current step is the last step. */
  goToNext: (onNext?: (step: StepValue<T>) => void) => void;

  /** Go to the previous step. Does nothing if current step is the first step. */
  goToPrevious: (onPrevious?: (step: StepValue<T>) => void) => void;

  /** The name of the next step. */
  next: StepName<T> | undefined;

  /** The name of the previous step. */
  previous: StepName<T> | undefined;
}

export const useStepper = <T extends Record<string, unknown>>(steps: T): UseStepperReturn<T> => {
  const [index, setIndex] = useState(0);
  const stepNames = useMemo(() => {
    return Object.keys(steps).filter((key) => {
      const step = steps[key] as StepConfig;
      return !step.shouldSkip;
    });
  }, [steps]) as StepName<T>[];
  const next = useMemo(() => stepNames[index + 1], [stepNames, index]);
  const previous = useMemo(() => stepNames[index - 1], [stepNames, index]);

  const at = useCallback(
    (index: number) => {
      const stepName = stepNames[index] as StepName<T>;

      return steps[stepName];
    },
    [steps, stepNames]
  );

  const getStep = useCallback(
    (step: StepName<T>) => (stepNames.includes(step) ? steps[step] : undefined),
    [steps, stepNames]
  );

  const goTo = useCallback(
    (step: StepName<T>) => (stepNames.includes(step) ? setIndex(stepNames.indexOf(step)) : undefined),
    [stepNames]
  );

  const current = useMemo(() => at(index), [index, at]);

  const isFirst = useMemo(() => index === 0, [index]);

  const isLast = useMemo(() => index === stepNames.length - 1, [index, stepNames]);

  const goToNext = useCallback(
    (onNext?: (step: StepValue<T>) => void): void => {
      if (isLast) return;

      setIndex((i) => i + 1);

      const nextStepName = stepNames[index + 1];

      if (!nextStepName) {
        return;
      }

      const nextStep = getStep(nextStepName);

      if (nextStep) {
        onNext?.(nextStep);
      }
    },
    [getStep, index, isLast, stepNames]
  );

  const goToPrevious = useCallback(
    (onPrevious?: (step: StepValue<T>) => void): void => {
      if (isFirst) return;

      setIndex((i) => i - 1);

      const previousStepName = stepNames[index - 1];

      if (!previousStepName) {
        return;
      }

      const previousStep = getStep(previousStepName);

      if (previousStep) {
        onPrevious?.(previousStep);
      }
    },
    [getStep, index, isFirst, stepNames]
  );

  const isCurrent = useCallback((step: StepName<T>) => stepNames.indexOf(step) === index, [stepNames, index]);

  return { current, isCurrent, isFirst, isLast, goTo, getStep, next, previous, goToNext, goToPrevious, index };
};
