import { OutlinedInputProps } from '@mui/material';

export interface ColorInputFieldProps
  extends Omit<OutlinedInputProps, 'onChange' | 'select' | 'type' | 'multiline' | 'defaultValue'> {
  value: string;
  onChange?: (value: string) => void;
}
