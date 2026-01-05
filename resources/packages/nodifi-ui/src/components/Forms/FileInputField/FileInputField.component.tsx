import type { IconButtonProps, TextFieldProps } from '@mui/material';
import { InputAdornment, TextField, Typography } from '@mui/material';
import { getFileDetails, isFile } from '@nodifi/utils';
import prettyBytes from 'pretty-bytes';
import { ChangeEvent, DragEvent, forwardRef, useCallback, useMemo } from 'react';
import { FileInput } from './FileInput.component';

interface FileInputFieldProps extends Omit<
  TextFieldProps,
  'onChange' | 'select' | 'type' | 'multiline' | 'defaultValue'
> {
  acceptedTypes?: Readonly<FileInputAcceptType[]>;
  showFileSize?: boolean;
  clearIconButtonProps?: IconButtonProps;
  value?: File | null;
  onChange?: (value: File | null) => void;
  multiple?: boolean;
}

type FileInputAcceptType = 'image/*' | '.doc' | '.pdf' | 'image/png' | 'image/jpeg' | 'image/jpg' | 'image/svg+xml';

export const FileInputField = forwardRef<HTMLDivElement | null, FileInputFieldProps>(
  (
    { value, onChange, inputProps, placeholder, showFileSize, InputProps, acceptedTypes, ...rest }: FileInputFieldProps,
    ref
  ) => {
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

    const handleDrop = useCallback(
      (event: DragEvent<HTMLDivElement>) => {
        event.preventDefault();
        const file = event.dataTransfer?.files?.[0];

        if (file?.type && acceptedTypes && !(acceptedTypes as string[]).includes(file.type)) {
          return;
        }

        onChange?.(file || null);
      },
      [acceptedTypes, onChange]
    );

    return (
      <TextField
        ref={ref}
        type={'file'}
        value={value ?? undefined}
        onChange={handleChange}
        onDrop={handleDrop}
        onDragOver={(e) => {
          e.stopPropagation();
          e.preventDefault();
        }}
        sx={{
          overflow: 'hidden',
        }}
        slotProps={{
          input: {
            endAdornment: (
              <InputAdornment
                position="end"
                style={{ visibility: fileExists ? 'visible' : 'hidden', cursor: 'pointer' }}
              >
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
              cursor: 'pointer',
              accept: acceptedTypes?.join(','),
              ...inputProps,
              ...InputProps?.inputProps,
            },
            inputComponent: FileInput,
          },
        }}
        {...rest}
      />
    );
  }
);

FileInputField.displayName = 'FileInputField';
