import { LoadingStatus, NodifiIntegrations } from '@/constants';

export type KeyOfTypeOfLoadingStatus = keyof typeof LoadingStatus;
export type TypeOfLoadingStatus = (typeof LoadingStatus)[KeyOfTypeOfLoadingStatus];

export type KeyOfNodifiIntegrations = keyof typeof NodifiIntegrations;
export type TypeOfNodifiIntegrations = (typeof NodifiIntegrations)[KeyOfNodifiIntegrations];

export type Step = {
  isValid: () => boolean | Promise<boolean | undefined> | void;
  back?: () => void;
  onNext?: () => void;
  nextLabel?: string;
};

export interface FormHandle<T> {
  isValid: () => boolean;
  validate: () => Promise<boolean>;
  getValues: () => T | undefined;
}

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
  last_page_url: string | null | undefined;
  next_page_url: string | null | undefined;
  path: string;
  per_page: number;
  prev_page_url: string | null | undefined;
  to: number | null;
  total: number;
  links?: PaginatorLink[];
}

export type PasswordRequiremetTypes = {
  text: string;
  valid: () => boolean;
};
