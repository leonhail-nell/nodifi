import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';

import { DesktopDatePicker } from '@mui/x-date-pickers';
import { DateFormat } from '../../constants';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { StatCard } from './StatCard.component';

interface DealOverviewSectionProps {
  isLoading?: boolean;
  data?: App.Crm.Dashboard.Data.Responses.DealOverviewData;
  startDate: Date | null;
  endDate: Date | null;
  onStartDateChange: (date: Date | null) => void;
  onEndDateChange: (date: Date | null) => void;
}

export const DealOverviewSection = ({
  isLoading,
  data,
  startDate,
  endDate,
  onStartDateChange,
  onEndDateChange,
}: DealOverviewSectionProps) => {
  return (
    <Stack spacing={4}>
      <Stack direction="row" alignItems="center" justifyContent="space-between" flexWrap="wrap" spacing={2}>
        <Typography variant="h3">Deal Overview</Typography>

        <Stack direction="row" alignItems="center" spacing={1}>
          <DesktopDatePicker
            value={startDate}
            onChange={onStartDateChange}
            format={DateFormat.DAY_MONTH_YEAR}
            maxDate={endDate ?? undefined}
          />
          <Typography variant="small" color="text.secondary" mx={1}>
            -
          </Typography>
          <DesktopDatePicker
            value={endDate}
            onChange={onEndDateChange}
            format={DateFormat.DAY_MONTH_YEAR}
            minDate={startDate ?? undefined}
          />
        </Stack>
      </Stack>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        <StatCard
          title="New Deals"
          format="number"
          isLoading={isLoading}
          value={data?.newDeals.series[0]?.total}
          data={data?.newDeals}
        />
        <StatCard
          title="Settlements"
          format="number"
          isLoading={isLoading}
          value={data?.dealOverview.series[0]?.values[0]}
        />
        <StatCard
          title="Amount Financed"
          format="currency"
          isLoading={isLoading}
          value={data?.dealOverview.series[0]?.values[1]}
        />
        <StatCard
          title="Commission Ex GST"
          subtitle="Origination + Lender Rebate + Brokerage"
          format="currency"
          isLoading={isLoading}
          value={data?.dealOverview.series[0]?.values[2]}
        />
      </LayoutGrid>
    </Stack>
  );
};
