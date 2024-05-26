import { FileInput, FileInputFieldProps } from '@/components';
import { getFileDetails, isFile } from '@/utils';
import { InputAdornment, TextField, Typography } from '@mui/material';
import prettyBytes from 'pretty-bytes';
import { ChangeEvent, forwardRef, useCallback, useMemo } from 'react';

export const FileInputField = forwardRef<HTMLDivElement | null, FileInputFieldProps>(
  ({ value, onChange, inputProps, placeholder, showFileSize, InputProps, ...rest }: FileInputFieldProps, ref) => {
    const fileExists = useMemo(() => isFile(value), [value]);

    const inputTextValue = useMemo(() => {
      if (!value) return placeholder || '';
      return getFileDetails(value);
    }, [placeholder, value]);

    const handleChange = useCallback(
      (event: ChangeEvent<HTMLInputElement>) => {
        const files = event.target.files;
        onChange?.(files?.[0] || null);
      },
      [onChange]
    );

    return (
      <TextField
        ref={ref}
        type={'file'}
        value={value ?? undefined}
        onChange={handleChange}
        InputProps={{
          endAdornment: (
            <InputAdornment position="end" style={{ visibility: fileExists ? 'visible' : 'hidden' }}>
              {showFileSize ? (
                <Typography variant="caption" lineHeight={1}>
                  {prettyBytes(value?.size || 0)}
                </Typography>
              ) : null}
            </InputAdornment>
          ),
          inputProps: {
            text: inputTextValue,
            placeholder,
            value: '',
            ...inputProps,
            ...InputProps?.inputProps,
          },
          inputComponent: FileInput,
        }}
        {...rest}
      />
    );
  }
);
