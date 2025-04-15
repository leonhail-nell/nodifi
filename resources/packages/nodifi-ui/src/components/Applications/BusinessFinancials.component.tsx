import { Stack } from '@mui/material';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

interface BusinessFinancialsProps {
  income: App.ApplicationForms.Incomes.Data.Responses.BusinessIncomeData;
}

export const BusinessFinancials = ({ income }: BusinessFinancialsProps) => {
  const { incomeVerificationMethod, reportingPeriod, revenue, depreciation, profitBeforeTaxAnnual } = income;

  return (
    <Stack spacing={2}>
      <LayoutGrid breakPoints={{ xs: 12, sm: 4, md: 3 }} spacing={2}>
        <KeyValue keyText={'Income Verification Method'} valueText={incomeVerificationMethod} />
        <KeyValue keyText={'Reporting Period'} valueText={reportingPeriod} />
        <KeyValue keyText={'Total Revenue'} valueText={revenue?.currency} />
        <KeyValue keyText={'Total Depreciation'} valueText={depreciation?.currency} />
        <KeyValue keyText={'Profit Before Tax (Annual)'} valueText={profitBeforeTaxAnnual?.currency} />
      </LayoutGrid>
    </Stack>
  );
};
