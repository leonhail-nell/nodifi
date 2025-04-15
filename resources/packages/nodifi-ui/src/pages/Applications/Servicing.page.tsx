import { Typography } from '@mui/material';
import { useParams } from 'react-router-dom';
import {
  PageContainer,
  PageContent,
  PageLoader,
  ServicingMonthlyExpenses,
  ServicingMonthlyIncome,
  ServicingOverview,
} from '../../components';
import { useGetServicingDetails } from '../../hooks';

export const Servicing = () => {
  const { application } = useParams();
  const { isFetching } = useGetServicingDetails(application, { useErrorBoundary: true });

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer disableGutters={true}>
      <PageContent spacing={2} marginBlock={2}>
        <ServicingOverview />
        <Typography variant={'h3'}>Monthly Income</Typography>
        <ServicingMonthlyIncome />
        <Typography variant={'h3'}>Monthly Expenses</Typography>
        <Typography variant={'small'}>
          Monthly expenses shows servicing after liabilities to be paid out and does not include any new repayments from
          this opportunity.
        </Typography>
        <ServicingMonthlyExpenses />
      </PageContent>
    </PageContainer>
  );
};
