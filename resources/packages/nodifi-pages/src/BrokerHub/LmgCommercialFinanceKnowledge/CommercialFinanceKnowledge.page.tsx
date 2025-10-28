import { Stack } from '@mui/material';
import {
  BrokerHubCommercialFinancePageContent,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useBrokerHubContext,
} from '@nodifi/ui';

const CommercialFinanceKnowledge = () => {
  const { loanType } = useBrokerHubContext();

  return (
    <PageContainer size={loanType ? 'xl' : 'sm'} disableGutters={false}>
      <Stack sx={{ height: '100%' }}>
        <PageHeader>
          <PageTitle title="LMG Commercial Finance Knowledge" />
        </PageHeader>

        <PageContent>
          <BrokerHubCommercialFinancePageContent />
        </PageContent>
      </Stack>
    </PageContainer>
  );
};

export default CommercialFinanceKnowledge;
