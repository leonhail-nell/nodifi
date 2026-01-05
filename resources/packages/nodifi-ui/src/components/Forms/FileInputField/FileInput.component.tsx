import { Box, InputBaseComponentProps, Stack, Typography, styled } from '@mui/material';
import { forwardRef, useId } from 'react';

interface FileInputProps extends InputBaseComponentProps {
  text: string | { filename: string; extension: string };
  isPlaceholder: boolean;
}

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

export const FileInput = forwardRef<HTMLInputElement, FileInputProps>(({ text, ...rest }, ref) => {
  const id = useId();

  return (
    <label htmlFor={id} style={{ flexGrow: 1, position: 'relative', cursor: 'pointer' }}>
      <input {...rest} ref={ref} id={id} style={{ visibility: 'hidden' }} />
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
});

FileInput.displayName = 'FileInput';
