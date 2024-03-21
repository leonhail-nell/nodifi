import { BoxProps } from '@mui/material';
import { Content } from '@tiptap/react';
import { Ref } from 'react';

export interface TextEditorFieldProps extends Omit<BoxProps, 'onChange'> {
  editable?: boolean;
  error?: boolean;
  onBlur?: () => void;
  onChange?: (value: string) => void;
  ref?: Ref<HTMLDivElement>;
  value?: Content;
}
