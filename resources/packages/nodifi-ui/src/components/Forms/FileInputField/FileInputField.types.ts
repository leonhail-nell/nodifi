import type { IconButtonProps, TextFieldProps } from '@mui/material';

export interface FileInputFieldProps
  extends Omit<TextFieldProps, 'onChange' | 'select' | 'type' | 'multiline' | 'defaultValue'> {
  showFileSize?: boolean;
  clearIconButtonProps?: IconButtonProps;
  value?: File | null;
  onChange?: (value: File | null) => void;
  multiple?: boolean;
}
