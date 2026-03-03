import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { formatCurrencyCompact } from '@nodifi/utils';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import type { FinancialYearData } from './businessDashboard.types';
import { FinancialYearChart } from './FinancialYearChart.component';

interface FinancialYearSectionProps {
  data: FinancialYearData;
}

export const FinancialYearSection = ({ data }: FinancialYearSectionProps) => {
  return (
    <Stack spacing={2}>
      <Typography variant="h6">This Financial Year</Typography>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, md: 6 }}>
        <FinancialYearChart title="New Deals" data={data.newDeals} />
        <FinancialYearChart title="Settlements" data={data.settlements} />
        <FinancialYearChart title="Amount Financed" data={data.amountFinanced} yAxisFormatter={formatCurrencyCompact} />
        <FinancialYearChart
          title="Commission Ex GST"
          data={data.commissionExGst}
          yAxisFormatter={formatCurrencyCompact}
        />
      </LayoutGrid>
    </Stack>
  );
};
