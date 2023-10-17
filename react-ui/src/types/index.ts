export interface FormHandle<T> {
  isValid: () => boolean;
  validate: () => Promise<boolean>;
  getValues: () => T;
}
