import { Ref } from 'react';

export interface TextEditorFieldProps {
  ref?: Ref<HTMLDivElement>;
  error?: boolean;
  editable?: boolean;
  value?: string;
  onChange?: (value: string) => void;
  onBlur?: () => void;
}
