import ErrorOutline from '@mui/icons-material/ErrorOutline';
import Send from '@mui/icons-material/Send';
import { Stack, Typography } from '@mui/material';
import { SMSEnumsSmsStatus, TypeOfSMSEnumsSmsStatus } from '@nodifi/types';
import { SmsStatusText } from '../../constants';

export interface SmsStatusLabelProps {
  status: TypeOfSMSEnumsSmsStatus;
}

export const SmsStatusLabel = ({ status }: SmsStatusLabelProps) => {
  return (
    <Stack direction={'row'} spacing={0.5} alignItems={'center'}>
      {status === SMSEnumsSmsStatus.Sending ? (
        <Send fontSize={'inherit'} color={'info'} />
      ) : (
        <ErrorOutline fontSize={'inherit'} color={'error'} />
      )}
      <Typography variant={'small'} color={status === SMSEnumsSmsStatus.Sending ? 'info.main' : 'error.main'}>
        {SmsStatusText[status]}
      </Typography>
    </Stack>
  );
};
