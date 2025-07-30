import { Stack } from '@mui/material';
import {
  BrokerHubAssetFinancePageContent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useBrokerHubContext,
} from '@nodifi/ui';
import { useNavigate } from 'react-router-dom';

export const BrokerHubAssetFinancePage = () => {
  const { parsedLenders, loanType, setApplicantType, setLoanType, setLoanCategory } = useBrokerHubContext();
  const navigate = useNavigate();

  return (
    <PageContainer size={loanType ? 'xl' : 'sm'} disableGutters={false}>
      <Stack sx={{ height: '100%' }}>
        <PageHeader>
          {loanType && <NavigationBack label="Broker Hub" buttonProps={{ onClick: () => navigate(`/broker-hub`) }} />}
          <PageTitle title="LMG Asset Finance Knowledge" />
        </PageHeader>

        <PageContent>
          <BrokerHubAssetFinancePageContent
            parsedLenders={parsedLenders}
            loanType={loanType}
            setApplicantType={setApplicantType}
            setLoanCategory={setLoanCategory}
            setLoanType={setLoanType}
          />
        </PageContent>
      </Stack>
    </PageContainer>
  );
};
export default BrokerHubAssetFinancePage;
