import { KeyValue, LayoutGrid } from '@/components';
import { formatPhoneWithPattern } from '@/utils';
import { Stack, Typography } from '@mui/material';

export interface ClientDetailsProps {
  client: App.PartnerPortal.Referrals.Data.Responses.ClientData;
}

export const ClientDetails = ({ client }: ClientDetailsProps) => {
  const { fullName, mobile, phone, email } = client;

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Client Details</Typography>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
        <KeyValue keyText={'Full Name'} valueText={fullName} />
        <KeyValue keyText={'Mobile Number'} valueText={formatPhoneWithPattern(mobile)} />
        <KeyValue keyText={'Other Contact Number'} valueText={formatPhoneWithPattern(phone)} />
        <KeyValue keyText={'Email'} valueText={email} />
      </LayoutGrid>
    </Stack>
  );
};
