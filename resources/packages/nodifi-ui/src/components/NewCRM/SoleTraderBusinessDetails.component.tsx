import { Stack, Typography } from '@mui/material';
import { KeyValue } from '../../components';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';

export const SoleTraderBusinessDetails = () => {
  const businessDetails = {
    abn: '12 345 678 901',
    tradingName: 'My Wine Co',
    abnStartDate: '01/01/2020',
    gstRegisteredDate: '01/01/2020',
    businessAddress: 'Level 5, Suite 1, 151 Pirie Street, Adelaide SA 5000',
  };

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Sole Trader Business Details</Typography>
      <LayoutGrid breakPoints={{ xs: 12, sm: 3, md: 2 }}>
        <KeyValue keyText={'ABN'} valueText={businessDetails.abn ?? '-'} />
        <KeyValue keyText={'Trading Name'} valueText={businessDetails.tradingName ?? '-'} />
        <KeyValue keyText={'ABN Start Date'} valueText={businessDetails.abnStartDate ?? '-'} />
        <KeyValue keyText={'GST Registered Date'} valueText={businessDetails.gstRegisteredDate ?? '-'} />
        <LayoutGridItem breakPoints={{ sm: 12, md: 4 }}>
          <KeyValue keyText={'Business Address'} valueText={businessDetails.businessAddress ?? '-'} />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};
