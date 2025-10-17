import Done from '@mui/icons-material/Done';
import WarningAmber from '@mui/icons-material/WarningAmber';
import { Stack } from '@mui/material';
import { KeyValue } from '@nodifi/ui';
import React from 'react';

type ValidatedKeyValueProps = React.ComponentProps<typeof KeyValue> & {
  isValid: boolean;
};

export const ValidatedKeyValue = ({ isValid, ...keyValueProps }: ValidatedKeyValueProps) => {
  return (
    <Stack spacing={2} alignItems={'center'} direction={'row'}>
      {isValid ? <Done color={'success'} /> : <WarningAmber color={'warning'} />}
      <KeyValue {...keyValueProps} />
    </Stack>
  );
};
