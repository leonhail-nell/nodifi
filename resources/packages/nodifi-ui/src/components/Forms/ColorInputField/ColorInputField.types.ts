import { TextFieldProps } from '@mui/material';

export interface ColorInputFieldProps
  extends Omit<TextFieldProps, 'onChange' | 'select' | 'type' | 'multiline' | 'defaultValue'> {
  value: string;
  onChange?: (value: string) => void;
}
