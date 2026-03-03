import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { DatePicker } from '@mui/x-date-pickers/DatePicker';
import { subDays } from 'date-fns';
import { useState } from 'react';

import { DateFormat } from '../../constants';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import type { DealOverviewData } from './businessDashboard.types';
import { StatCard } from './StatCard.component';

interface DealOverviewSectionProps {
  data: DealOverviewData;
}

export const DealOverviewSection = ({ data }: DealOverviewSectionProps) => {
  const [startDate, setStartDate] = useState<Date | null>(subDays(new Date(), 90));
  const [endDate, setEndDate] = useState<Date | null>(new Date());

  return (
    <Stack spacing={2}>
      <Stack direction="row" alignItems="center" justifyContent="space-between" flexWrap="wrap" spacing={2}>
        <Typography variant="h6">Deal Overview</Typography>

        <Stack direction="row" alignItems="center" spacing={1}>
          <DatePicker
            label="From"
            value={startDate}
            onChange={setStartDate}
            format={DateFormat.DAY_MONTH_YEAR}
            slotProps={{ textField: { size: 'small' } }}
          />
          <Typography variant="body2" color="text.secondary">
            —
          </Typography>
          <DatePicker
            label="To"
            value={endDate}
            onChange={setEndDate}
            format={DateFormat.DAY_MONTH_YEAR}
            slotProps={{ textField: { size: 'small' } }}
          />
        </Stack>
      </Stack>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        <StatCard label="New Deals" value={data.newDeals.total} format="number" statusBar={data.newDeals.statuses} />
        <StatCard label="Settlements" value={data.settlements} format="number" />
        <StatCard label="Amount Financed" value={data.amountFinanced} format="currency" />
        <StatCard
          label="Commission Ex GST"
          value={data.commissionExGst}
          format="currency"
          subtitle="Origination + Lender Rebate + Brokerage"
        />
      </LayoutGrid>
    </Stack>
  );
};
