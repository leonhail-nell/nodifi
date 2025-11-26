import { Stack, Typography } from '@mui/material';
import { format } from 'date-fns';
import { KeyValue } from '..';
import { DateFormat } from '../../constants';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';

export const SoleTraderBusinessDetails = ({
  abn,
  tradingName,
  abnStartDate,
  gstRegisteredDate,
  businessAddress,
}: Pick<
  App.Crm.Individuals.Data.Responses.HomeData,
  'abn' | 'tradingName' | 'abnStartDate' | 'gstRegisteredDate' | 'businessAddress'
>) => {
  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Sole Trader Business Details</Typography>
      <LayoutGrid breakPoints={{ xs: 12, sm: 3, md: 2 }}>
        <KeyValue keyText={'ABN'} valueText={abn ?? '-'} />
        <KeyValue keyText={'Trading Name'} valueText={tradingName ?? '-'} />
        <KeyValue
          keyText={'ABN Start Date'}
          valueText={abnStartDate ? format(abnStartDate, DateFormat.DAY_MONTH_YEAR) : '-'}
        />
        <KeyValue
          keyText={'GST Registered Date'}
          valueText={gstRegisteredDate ? format(gstRegisteredDate, DateFormat.DAY_MONTH_YEAR) : '-'}
        />
        <LayoutGridItem breakPoints={{ sm: 12, md: 4 }}>
          <KeyValue keyText={'Business Address'} valueText={businessAddress ?? '-'} />
        </LayoutGridItem>
      </LayoutGrid>
    </Stack>
  );
};
