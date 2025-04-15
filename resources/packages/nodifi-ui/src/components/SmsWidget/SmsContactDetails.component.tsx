import { Stack, Typography } from '@mui/material';

export interface SmsContactDetailsProps {
  sms: App.SMS.Data.Responses.SmsData;
}

export const SmsContactDetails = ({ sms }: SmsContactDetailsProps) => {
  return (
    <Stack>
      <Typography variant={'body2'}>To: {sms.to}</Typography>
      <Typography variant={'small'}>From: {sms.smsSender}</Typography>
    </Stack>
  );
};
