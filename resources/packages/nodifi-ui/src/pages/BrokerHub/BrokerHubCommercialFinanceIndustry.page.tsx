import { Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  DataGroup,
  IndustryCards,
  LoanTypeSelector,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
} from '../../components';
import { DEFAULT_INDEX } from '../../constants';
import { useBrokerHubContext } from '../../providers';

export const BrokerHubCommercialFinanceIndustryPage = () => {
  const navigate = useNavigate();
  const { industry: industryParam } = useParams();
  const { parsedLenders, classification, industry, setLoanType, setIndustry, setClassification } =
    useBrokerHubContext();

  if (!classification) {
    navigate('/broker-hub/lmg-commercial-finance-knowledge');
  }

  const handleNavigateBack = useCallback(() => {
    setLoanType(null);
    setIndustry(null);
    setClassification(null);
    navigate(`/broker-hub`);
  }, [setLoanType, setIndustry, setClassification, navigate]);

  return (
    <PageContainer size={industry ? 'xl' : 'sm'}>
      <Stack sx={{ height: '100%' }}>
        <PageHeader>
          {industryParam && <NavigationBack label="Broker Hub" buttonProps={{ onClick: handleNavigateBack }} />}

          <PageTitle title="LMG Commercial Finance Knowledge" />
        </PageHeader>

        {!industryParam ? (
          <Stack direction="column" spacing={2} useFlexGap>
            <Typography variant="body1">Please select a loan to view:</Typography>

            <IndustryCards />
          </Stack>
        ) : (
          <Stack flexGrow="1">
            <DataGroup
              keys={Object.keys(parsedLenders[DEFAULT_INDEX]?.items || [])}
              data={parsedLenders}
              filter={LoanTypeSelector}
            />
          </Stack>
        )}
      </Stack>
    </PageContainer>
  );
};
