import { Stack, Typography } from '@mui/material';
import { SMSEnumsSmsStatus } from '@nodifi/types';
import { format } from 'date-fns';
import { useMemo } from 'react';
import { SmsStatusLabel } from './SmsStatusLabel.component';

export interface SmsBubbleProps {
  sms: App.SMS.Data.Responses.SmsMessageData;
}

export const SmsBubble = ({ sms }: SmsBubbleProps) => {
  const showStatusLabel = useMemo(
    () =>
      sms.status === SMSEnumsSmsStatus.NoCredits ||
      sms.status === SMSEnumsSmsStatus.FailedToSend ||
      sms.status === SMSEnumsSmsStatus.Sending ||
      sms.status === SMSEnumsSmsStatus.WrongNumber,
    [sms.status]
  );

  const showDeliveredAt = useMemo(() => {
    return format(new Date(sms.deliveredAt), "dd/MM/yyyy 'at' h:mmaaa");
  }, [sms.deliveredAt]);

  return (
    <Stack bgcolor={(theme) => theme.palette.grey['200']} borderRadius={2} padding={1.5} spacing={0.5}>
      <Typography variant={'small'}>{showDeliveredAt}</Typography>
      <Typography>{sms.message}</Typography>
      {showStatusLabel && <SmsStatusLabel status={sms.status} />}
    </Stack>
  );
};
