import { SmsStatusLabel } from '@/components';
import { SMSEnumsSmsStatus } from '@/types/enums';
import { Stack, Typography } from '@mui/material';
import { useMemo } from 'react';

export interface SmsBubbleProps {
  sms: App.SMS.Data.Responses.SmsMessageData;
}

export const SmsBubble = ({ sms }: SmsBubbleProps) => {
  const showStatusLabel = useMemo(() => sms.status !== SMSEnumsSmsStatus.Delivered, [sms.status]);

  return (
    <Stack bgcolor={(theme) => theme.palette.grey['200']} borderRadius={2} padding={1.5} spacing={0.5}>
      <Typography variant={'small'}>{sms.deliveredAt}</Typography>
      <Typography>{sms.message}</Typography>
      {showStatusLabel && <SmsStatusLabel status={sms.status} />}
    </Stack>
  );
};
