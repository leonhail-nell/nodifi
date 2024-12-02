import { KeyValue, LayoutGrid } from '@/components';
import { Stack, Typography } from '@mui/material';

export type ContactInformationRowProps = {
  contactName: string;
  contactMobile: string;
  contactLandline: string;
};

export const ContactInformationRow = ({ contactName, contactMobile, contactLandline }: ContactInformationRowProps) => {
  return (
    <Stack spacing={1}>
      <Typography variant={'h6'}>Contact Person</Typography>

      <LayoutGrid columnSpacing={2} rowSpacing={1} breakPoints={{ sm: 4, md: 2 }}>
        <KeyValue keyText={'Name'} valueText={contactName} />
        <KeyValue keyText={'Landline'} valueText={contactLandline} />
        <KeyValue keyText={'Direct Mobile'} valueText={contactMobile} />
      </LayoutGrid>
    </Stack>
  );
};
