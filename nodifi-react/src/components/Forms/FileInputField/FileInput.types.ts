import { InputBaseComponentProps } from '@mui/material';

export type FileInputProps = InputBaseComponentProps & {
  text: string | { filename: string; extension: string };
  isPlaceholder: boolean;
};
