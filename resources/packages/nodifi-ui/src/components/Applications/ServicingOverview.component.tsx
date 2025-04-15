import { Stack } from '@mui/material';
import { useParams } from 'react-router-dom';
import { useGetServicingDetails } from '../../hooks';
import { KeyValue } from '../common/KeyValue.component';

export const ServicingOverview = () => {
  const { application } = useParams();
  const { data: servicingDetails } = useGetServicingDetails(application);

  return (
    <Stack direction={'row'} spacing={2}>
      <KeyValue keyText={'Total Monthly Income'} valueText={servicingDetails?.totalMonthlyIncome.currency} />
      <KeyValue
        keyText={'Total Monthly Expenses'}
        valueText={servicingDetails?.totalExpenses.totalMonthlyExpense.currency}
      />
      <KeyValue keyText={'Surplus'} valueText={servicingDetails?.surplus.currency} />
    </Stack>
  );
};
