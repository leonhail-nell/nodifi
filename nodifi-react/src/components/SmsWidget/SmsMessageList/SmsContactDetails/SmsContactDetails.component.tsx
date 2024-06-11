import { Stack, Typography } from '@mui/material';

export interface SmsContactDetailsProps {
  sms: App.SMS.Data.Responses.SmsData;
}

export const SmsContactDetails = ({ sms }: SmsContactDetailsProps) => {
  return (
    <Stack>
      <Typography variant={'body2'}>To: {sms.recipient?.name ?? sms.other_recipient}</Typography>
      <Typography variant={'small'}>From: {sms.senderId}</Typography>
    </Stack>
  );
};
