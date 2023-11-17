export * from './common';
export * from './loans';
export * from './logos';

export interface FormHandle<T> {
  isValid: () => boolean;
  validate: () => Promise<boolean>;
  getValues: () => T;
}
