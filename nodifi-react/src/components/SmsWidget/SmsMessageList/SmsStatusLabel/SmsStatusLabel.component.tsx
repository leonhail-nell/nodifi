import { SmsStatusText } from '@/constants';
import { SMSEnumsSmsStatus, TypeOfSMSEnumsSmsStatus } from '@/types/enums';
import { ErrorOutline, Send } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';

export interface SmsStatusLabelProps {
  status: TypeOfSMSEnumsSmsStatus;
}

export const SmsStatusLabel = ({ status }: SmsStatusLabelProps) => {
  return (
    <Stack borderRadius={2} direction={'row'} spacing={0.5}>
      {status === SMSEnumsSmsStatus.Sending ? (
        <Send fontSize={'small'} color={'info'} />
      ) : (
        <ErrorOutline fontSize={'small'} color={'error'} />
      )}
      <Typography variant={'small'} color={status === SMSEnumsSmsStatus.Sending ? 'info.main' : 'error.main'}>
        {SmsStatusText[status]}
      </Typography>
    </Stack>
  );
};
