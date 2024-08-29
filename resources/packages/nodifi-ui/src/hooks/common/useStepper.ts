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
//   },
//   step2: {
//     name: 'Address Details',
//     isValid: () => undefined,
//   },
//   step3: {
//     name: 'Confirmation',
//     isValid: () => undefined,
//   },
// });

export interface UseStepperReturn<StepName, Step> {
  /** Index of the current step. */
  index: number;

  /** Current step */
  current: Step;

  /** Is the stepper on the first step. */
  isFirst: boolean;

  /** Is the stepper on the last step. */
  isLast: boolean;

  /** Is the stepper on the last step. */
  isCurrent: (step: StepName) => boolean;

  /** Get a step by it's name. */
  getStep: (step: StepName) => Step | undefined;

  /** Go to a step by it's name */
  goTo: (step: StepName) => void;

  /** Go to the next step. Does nothing if current step is the last step. */
  goToNext: (onNext?: (step: Step) => void) => void;

  /** Go to the previous step. Does nothing if current step is the first step. */
  goToPrevious: (onPrevious?: (step: Step) => void) => void;

  /** The name of the next step. */
  next: StepName | undefined;

  /** The name of the previous step. */
  previous: StepName | undefined;
}

// Disable ANY to allow us to infer the correct types from the stepper object.
// eslint-disable-next-line @typescript-eslint/no-explicit-any
export const useStepper = <T extends Record<string, any>>(
  steps: T
): UseStepperReturn<Exclude<keyof T, symbol>, T[keyof T]> => {
  const [index, setIndex] = useState(0);
  const [stepsState] = useState(steps);
  const stepNames = useMemo(() => Object.keys(stepsState), [stepsState]);
  const next = useMemo(() => stepNames[index + 1] as Exclude<keyof T, symbol> | undefined, [stepNames, index]);
  const previous = useMemo(() => stepNames[index - 1] as Exclude<keyof T, symbol> | undefined, [stepNames, index]);

  const at = useCallback(
    (index: number) => {
      const stepName = stepNames[index];

      if (!stepName) {
        return new Error('No step name exists for this index.');
      }

      return stepsState[stepName];
    },
    [stepsState, stepNames]
  );

  const getStep = useCallback(
    // eslint-disable-next-line @typescript-eslint/no-explicit-any
    (step: any) => (stepNames.includes(step) ? at(stepNames.indexOf(step)) : undefined),
    [stepNames, at]
  );

  const goTo = useCallback(
    // eslint-disable-next-line @typescript-eslint/no-explicit-any
    (step: any) => (stepNames.includes(step) ? setIndex(stepNames.indexOf(step)) : undefined),
    [stepNames]
  );

  const current = useMemo(() => at(index), [index, at]);

  const isFirst = useMemo(() => index === 0, [index]);

  const isLast = useMemo(() => index === stepNames.length - 1, [index, stepNames]);

  const goToNext = useCallback(
    // eslint-disable-next-line @typescript-eslint/no-explicit-any
    (onNext?: (step: any) => void) => {
      if (isLast) return;

      setIndex((i) => i + 1);

      onNext?.(getStep(stepNames[index + 1]));
    },
    [getStep, index, isLast, stepNames]
  );

  const goToPrevious = useCallback(
    // eslint-disable-next-line @typescript-eslint/no-explicit-any
    (onPrevious?: (step: any) => void) => {
      if (isFirst) return;

      setIndex((i) => i - 1);

      onPrevious?.(getStep(stepNames[index - 1]));
    },
    [getStep, index, isFirst, stepNames]
  );

  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  const isCurrent = useCallback((step: any) => stepNames.indexOf(step) === index, [stepNames, index]);

  return { current, isCurrent, isFirst, isLast, goTo, getStep, next, previous, goToNext, goToPrevious, index };
};
