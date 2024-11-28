import { InputBaseComponentProps } from '@mui/material';

export interface FileInputProps extends InputBaseComponentProps {
  text: string | { filename: string; extension: string };
  isPlaceholder: boolean;
}
