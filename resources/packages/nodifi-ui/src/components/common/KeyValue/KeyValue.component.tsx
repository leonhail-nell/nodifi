import { Stack, Typography } from '@mui/material';
import { KeyValueProps } from './KeyValue.types';

export const KeyValue = ({ keyText, valueText, keyProps, valueProps, ...rest }: KeyValueProps) => {
  return (
    <Stack {...rest}>
      <Typography {...keyProps} color={(theme) => theme.palette.text.secondary}>
        {keyText || <>&nbsp;</>}
      </Typography>
      <Typography {...valueProps} color={(theme) => theme.palette.text.primary} fontWeight={500}>
        {!valueText || valueText === '' ? '-' : valueText || <>&nbsp;</>}
      </Typography>
    </Stack>
  );
};
