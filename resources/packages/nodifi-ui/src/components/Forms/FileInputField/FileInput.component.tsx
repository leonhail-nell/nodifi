import { FileInputProps } from '@/components';
import { Box, Stack, Typography, styled } from '@mui/material';
import { forwardRef, useId } from 'react';

const StyleBox = styled(Box)(() => ({
  position: 'absolute',
  left: 0,
  right: 0,
  top: 0,
  bottom: 0,
  zIndex: 2,
  display: 'flex',
  alignItems: 'center',
}));

export const FileInput = forwardRef<HTMLInputElement, FileInputProps>(
  ({ text, ...restInputProps }: FileInputProps, ref) => {
    const id = useId();

    return (
      <label htmlFor={id} style={{ flexGrow: 1, position: 'relative' }}>
        <input {...restInputProps} ref={ref} id={id} style={{ visibility: 'hidden' }} />
        {text ? (
          <StyleBox>
            {typeof text === 'string' ? (
              <Stack direction={'row'} paddingX={3}>
                <Typography color={'text.secondary'}>{text}</Typography>
              </Stack>
            ) : (
              <Stack direction={'row'} paddingX={3}>
                <Typography>{text.filename}</Typography>
                <Typography>.{text.extension}</Typography>
              </Stack>
            )}
          </StyleBox>
        ) : null}
      </label>
    );
  }
);
