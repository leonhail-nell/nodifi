import { Stack, Typography } from '@mui/material';
import { formatPhoneWithPattern } from '../../../utils';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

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
        <KeyValue keyText={'Landline'} valueText={formatPhoneWithPattern(contactLandline)} />
        <KeyValue keyText={'Direct Mobile'} valueText={formatPhoneWithPattern(contactMobile)} />
      </LayoutGrid>
    </Stack>
  );
};
