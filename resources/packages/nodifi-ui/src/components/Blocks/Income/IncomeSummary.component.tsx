import AttachMoney from '@mui/icons-material/AttachMoney';
import HistoryOutlined from '@mui/icons-material/HistoryOutlined';
import { Stack } from '@mui/material';
import { IllionInsightsCard, IllionInsightsDrawer, IncomeCard } from '../../../components';
import { useFeatureAccess } from '../../../hooks';

type IncomeSummaryProps = {
  totalEmployment?: string;
  totalMonthlyIncome?: string;
};

export const IncomeSummary = ({ totalEmployment, totalMonthlyIncome }: IncomeSummaryProps) => {
  const { currentUser } = useFeatureAccess();

  return (
    <Stack spacing={1}>
      <Stack direction={'row'} spacing={3}>
        <IncomeCard title={'Total Employment'} value={totalEmployment || '0 months'} icon={HistoryOutlined} />
        <IncomeCard title={'Total Monthly Income'} value={totalMonthlyIncome || '$0.00'} icon={AttachMoney} />
        {currentUser?.user?.features?.bankStatements && <IllionInsightsCard />}
        <IllionInsightsDrawer />
      </Stack>
    </Stack>
  );
};
