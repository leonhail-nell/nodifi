import Stack from '@mui/material/Stack';
import Typography from '@mui/material/Typography';
import { formatCurrency, formatCurrencyCompact } from '@nodifi/utils';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FinancialYearChart } from './FinancialYearChart.component';

interface FinancialYearSectionProps {
  data: App.Crm.Dashboard.Data.Responses.FinancialYearReportData | undefined;
  isLoading: boolean;
}

export const FinancialYearSection = ({ data, isLoading }: FinancialYearSectionProps) => {
  return (
    <Stack spacing={2}>
      <Typography variant="h3">This Financial Year</Typography>

      <LayoutGrid container spacing={2} breakPoints={{ xs: 12, md: 6 }}>
        <FinancialYearChart title="New Deals" data={data?.newDeals} isLoading={isLoading} />
        <FinancialYearChart title="Settlements" data={data?.settlements} isLoading={isLoading} />
        <FinancialYearChart
          title="Amount Financed"
          isLoading={isLoading}
          data={data?.amountFinanced}
          yAxisFormatter={formatCurrencyCompact}
          yTooltipFormatter={(val) => formatCurrency(val, 0)}
        />
        <FinancialYearChart
          title="Commission Ex GST"
          data={data?.commission}
          yAxisFormatter={formatCurrencyCompact}
          yTooltipFormatter={(val) => formatCurrency(val, 0)}
          isLoading={isLoading}
        />
      </LayoutGrid>
    </Stack>
  );
};
