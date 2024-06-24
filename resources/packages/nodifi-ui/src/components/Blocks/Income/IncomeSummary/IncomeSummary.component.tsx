import { IncomeCard } from '@/components';
import { AttachMoney, HistoryOutlined } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';

type IncomeSummaryProps = {
  totalEmployment?: string;
  totalMonthlyIncome?: string;
  showWarning?: boolean;
};

export const IncomeSummary = ({ totalEmployment, totalMonthlyIncome, showWarning }: IncomeSummaryProps) => {
  return (
    <Stack spacing={1}>
      <Stack direction={'row'} spacing={3}>
        <IncomeCard title={'Total Employment'} value={totalEmployment || '0 Years, 0 Months'} icon={HistoryOutlined} />

        <IncomeCard title={'Total Monthly Income'} value={totalMonthlyIncome || '$0.00'} icon={AttachMoney} />
      </Stack>

      {showWarning && (
        <Typography variant={'small'} sx={(theme) => ({ color: theme.palette.warning.main })}>
          Warning. Please provide 3 years of employment history.
        </Typography>
      )}
    </Stack>
  );
};
