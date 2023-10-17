import { ReactNode } from 'react';

export interface FieldWrapperProps {
  fieldId: string;
  label?: string;
  children: ReactNode;
  error?: boolean;
  helpText?: string;
  errorMessage?: string;
}
