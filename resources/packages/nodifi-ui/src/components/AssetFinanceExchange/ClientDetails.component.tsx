import { Stack, Typography } from '@mui/material';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export interface ClientDetailsProps {
  client: App.PartnerPortal.Referrals.Data.Responses.ClientData;
}

export const ClientDetails = ({ client }: ClientDetailsProps) => {
  const { fullName, mobile, email } = client;

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Client Details</Typography>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
        <KeyValue keyText={'Full Name'} valueText={fullName} />
        <KeyValue keyText={'Mobile Number'} valueText={formatPhoneWithPattern(mobile)} />
        <KeyValue keyText={'Email'} valueText={email} />
      </LayoutGrid>
    </Stack>
  );
};
