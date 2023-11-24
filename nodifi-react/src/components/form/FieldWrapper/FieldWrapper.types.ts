import { ReactNode } from 'react';

export interface FieldWrapperProps {
  fieldId: string;
  label?: string;
  renderField?: (error: boolean) => ReactNode;
  error?: boolean;
  helpText?: string;
  errorMessage?: string;
  counter?: boolean;
  length?: number;
  maxLength?: number;
}
