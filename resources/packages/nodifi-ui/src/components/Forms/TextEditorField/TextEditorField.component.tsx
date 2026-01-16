import { BoxProps } from '@mui/material';
import { Content } from '@tiptap/react';
import { forwardRef } from 'react';
import { TextEditorFieldContent } from './TextEditorFieldContent.component';
import { TextEditorFieldProvider } from './TextEditorFieldProvider.component';

export interface TextEditorFieldProps extends Omit<BoxProps, 'onChange'> {
  editable?: boolean;
  error?: boolean;
  onBlur?: () => void;
  onChange?: (value: string) => void;
  value?: Content;
  isScratchPad?: boolean;
}

export const TextEditorField = forwardRef<HTMLDivElement | null, TextEditorFieldProps>(
  (
    { editable = true, value = '', onChange, onBlur, error, isScratchPad = false, ...rest }: TextEditorFieldProps,
    ref
  ) => {
    return (
      <TextEditorFieldProvider
        onChange={onChange}
        onBlur={onBlur}
        editable={editable}
        value={value}
        isScratchPad={isScratchPad}
      >
        <TextEditorFieldContent error={error} innerRef={ref} {...rest} />
      </TextEditorFieldProvider>
    );
  }
);

TextEditorField.displayName = 'TextEditorField';
