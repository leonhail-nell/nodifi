import type { ComputedRef, FunctionalComponent, InjectionKey, Ref } from 'vue';

export type Option = {
  id: string | number;
  value: string;
};

export type LoanType = {
  text: 'Consumer Asset' | 'Personal Loan' | 'Commercial Asset' | 'Business Funding';
  loanType: 'Asset Finance' | 'Unsecured';
  applicationType: 'Consumer - Individual' | 'Commercial - Sole Trader';
  icon: FunctionalComponent;
};

export interface Paginator<T> {
  data: T[];
  meta?: PaginatorMeta;
  links?: PaginatorLink[];
}

export interface PaginatorLink {
  url: string | null | undefined;
  label: string;
  active: boolean;
}

export interface PaginatorItem {
  url: string | null | undefined;
  label: string;
  isPage: boolean;
  isActive: boolean;
  isPrevious: boolean;
  isNext: boolean;
  isCurrent: boolean;
  isSeparator: boolean;
}

export interface PaginatorMeta {
  current_page: number;
  first_page_url: string;
  from: number | null;
  last_page: number;
  last_page_url: string;
  next_page_url: string | null | undefined;
  path: string;
  per_page: number;
  prev_page_url: string | null | undefined;
  to: number | null;
  total: number;
  links?: PaginatorLink[];
}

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

export type UnwrapArray<T> = T extends Array<infer U> ? U : T;
