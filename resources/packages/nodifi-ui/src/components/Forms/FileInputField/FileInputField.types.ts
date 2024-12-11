import type { IconButtonProps, TextFieldProps } from '@mui/material';

export interface FileInputFieldProps
  extends Omit<TextFieldProps, 'onChange' | 'select' | 'type' | 'multiline' | 'defaultValue'> {
  acceptedTypes?: Readonly<FileInputAcceptType[]>;
  showFileSize?: boolean;
  clearIconButtonProps?: IconButtonProps;
  value?: File | null;
  onChange?: (value: File | null) => void;
  multiple?: boolean;
}

export type FileInputAcceptType = 'image/*' | '.doc' | '.pdf' | 'image/png' | 'image/jpeg' | 'image/jpg';
