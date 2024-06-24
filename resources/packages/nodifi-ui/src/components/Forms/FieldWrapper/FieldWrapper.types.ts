import { FormControlProps } from '@mui/material';
import { ReactNode } from 'react';

export interface FieldWrapperProps extends FormControlProps {
  fieldId: string;
  label?: string;
  renderField?: (error: boolean) => ReactNode;
  error?: boolean;
  helpText?: string;
  errorMessage?: string;
  counter?: boolean;
  length?: number;
  maxLength?: number;
  tooltip?: string;
  disableHelperText?: boolean;
}
