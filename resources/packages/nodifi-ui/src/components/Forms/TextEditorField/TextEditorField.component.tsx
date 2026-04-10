import { BoxProps } from '@mui/material';
import { Content } from '@tiptap/react';
import { forwardRef, ReactNode } from 'react';
import { TextEditorFieldContent } from './TextEditorFieldContent.component';
import { TextEditorFieldProvider } from './TextEditorFieldProvider.component';

export interface TextEditorFieldProps extends Omit<BoxProps, 'onChange'> {
  editable?: boolean;
  error?: boolean;
  isLoading?: boolean;
  isStreaming?: boolean;
  streamingValue?: string;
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
      isStreaming = false,
      streamingValue,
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
        editable={editable && !isStreaming}
        value={value}
        isScratchPad={isScratchPad}
      >
        <TextEditorFieldContent
          error={error}
          isLoading={isLoading}
          isStreaming={isStreaming}
          streamingValue={streamingValue}
          innerRef={ref}
          toolbarAction={toolbarAction}
          {...rest}
        />
      </TextEditorFieldProvider>
    );
  }
);

TextEditorField.displayName = 'TextEditorField';
