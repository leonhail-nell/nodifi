import { IncomeCard } from '@/components';
import { AttachMoney, HistoryOutlined } from '@mui/icons-material';
import { Stack } from '@mui/material';

type IncomeSummaryProps = {
  totalEmployment?: string;
  totalMonthlyIncome?: string;
};

export const IncomeSummary = ({ totalEmployment, totalMonthlyIncome }: IncomeSummaryProps) => {
  return (
    <Stack spacing={1}>
      <Stack direction={'row'} spacing={3}>
        <IncomeCard title={'Total Employment'} value={totalEmployment || '0 Years, 0 Months'} icon={HistoryOutlined} />

        <IncomeCard title={'Total Monthly Income'} value={totalMonthlyIncome || '$0.00'} icon={AttachMoney} />
      </Stack>
    </Stack>
  );
};
