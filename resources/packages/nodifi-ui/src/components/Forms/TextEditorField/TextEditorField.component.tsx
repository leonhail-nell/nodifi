import { TextEditorFieldContent, TextEditorFieldProps, TextEditorFieldProvider } from '@/components';
import { forwardRef } from 'react';

export const TextEditorField = forwardRef<HTMLDivElement | null, TextEditorFieldProps>(
  ({ editable = true, value = '', onChange, onBlur, error, ...rest }: TextEditorFieldProps, ref) => {
    return (
      <TextEditorFieldProvider onChange={onChange} onBlur={onBlur} editable={editable} value={value}>
        <TextEditorFieldContent error={error} innerRef={ref} {...rest} />
      </TextEditorFieldProvider>
    );
  }
);
