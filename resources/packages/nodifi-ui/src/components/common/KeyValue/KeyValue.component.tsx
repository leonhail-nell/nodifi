import { Stack, Typography } from '@mui/material';
import { KeyValueProps } from './KeyValue.types';

export const KeyValue = ({ keyText, valueText, keyProps, valueProps, direction = 'column' }: KeyValueProps) => {
  return (
    <Stack direction={direction}>
      <Typography {...keyProps} color={(theme) => theme.palette.text.secondary}>
        {keyText || <>&nbsp;</>}
      </Typography>
      <Typography {...valueProps} color={(theme) => theme.palette.text.primary} fontWeight={500}>
        {valueText === '' ? '-' : valueText || <>&nbsp;</>}
      </Typography>
    </Stack>
  );
};
