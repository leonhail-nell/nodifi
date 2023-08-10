import type { ComputedRef, InjectionKey, Ref } from 'vue';

export type StepperAnimation = 'stepper-x-reverse-transition' | 'stepper-x-transition';

export type StepperProvide = {
  transition: ComputedRef<undefined | StepperAnimation>;
  transitionCount: Ref<number>;
  transitionHeight: Ref<undefined | string>;
  isReversed: Ref<boolean>;
  rootRef: Ref<HTMLElement | undefined>;
  register: (id: string) => void;
  unregister: (id: string) => void;
  steps: Ref<string[]>;
  isActive: (id: string) => boolean;
};

export const StepperSymbol: InjectionKey<StepperProvide> = Symbol.for('stepper');
