import { IncomeCard } from '@/components';
import { AttachMoney, HistoryOutlined } from '@mui/icons-material';
import { Stack, Typography } from '@mui/material';
import { Duration, formatDuration } from 'date-fns';

type IncomeSummaryProps = {
  totalEmployment: Duration;
  totalMonthlyIncome: string;
  showWarning?: boolean;
};

export const IncomeSummary = ({ totalEmployment, totalMonthlyIncome, showWarning }: IncomeSummaryProps) => {
  return (
    <Stack spacing={1}>
      <Stack direction={'row'} spacing={3}>
        <IncomeCard
          title={'Total Employment'}
          value={formatDuration(totalEmployment, { format: ['years', 'months'] })}
          icon={HistoryOutlined}
        />

        <IncomeCard title={'Total Monthly Income'} value={totalMonthlyIncome} icon={AttachMoney} />
      </Stack>

      {showWarning && (
        <Typography variant={'small'} sx={(theme) => ({ color: theme.palette.warning.main })}>
          Warning. Please provide 3 years of employment history.
        </Typography>
      )}
    </Stack>
  );
};
