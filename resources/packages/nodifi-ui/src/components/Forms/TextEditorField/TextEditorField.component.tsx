import { BoxProps } from '@mui/material';
import { Content } from '@tiptap/react';
import { forwardRef, ReactNode } from 'react';
import { TextEditorFieldContent } from './TextEditorFieldContent.component';
import { TextEditorFieldProvider } from './TextEditorFieldProvider.component';

export interface TextEditorFieldProps extends Omit<BoxProps, 'onChange'> {
  editable?: boolean;
  error?: boolean;
  isLoading?: boolean;
  onBlur?: () => void;
  onChange?: (value: string) => void;
  value?: Content;
  isScratchPad?: boolean;
  toolbarAction?: ReactNode;
}

export const TextEditorField = forwardRef<HTMLDivElement | null, TextEditorFieldProps>(
  (
    {
      editable = true,
      value = '',
      onChange,
      onBlur,
      error,
      isLoading = false,
      isScratchPad = false,
      toolbarAction,
      ...rest
    }: TextEditorFieldProps,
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
        <TextEditorFieldContent
          error={error}
          isLoading={isLoading}
          innerRef={ref}
          toolbarAction={toolbarAction}
          {...rest}
        />
      </TextEditorFieldProvider>
    );
  }
);

TextEditorField.displayName = 'TextEditorField';
