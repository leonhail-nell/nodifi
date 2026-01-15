import { Stack, Typography } from '@mui/material';
import {
  BankStatementsLoader,
  IllionInsightsCard,
  IllionInsightsDrawer,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  ServicingMonthlyExpenses,
  ServicingMonthlyIncome,
  ServicingOverview,
  useGetServicingDetails,
} from '@nodifi/ui';
import { useParams } from 'react-router';

const Servicing = () => {
  const { application } = useParams();
  const { isFetching } = useGetServicingDetails(application, { throwOnError: true });

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle variant={'flexible'} title={'Servicing'} />
      </PageHeader>
      <PageContent spacing={2}>
        <BankStatementsLoader>
          <Stack>
            <IllionInsightsCard />
          </Stack>
          <IllionInsightsDrawer />
        </BankStatementsLoader>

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

export default Servicing;
