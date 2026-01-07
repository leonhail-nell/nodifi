import { Stack } from '@mui/material';
import { brokerHub as paths } from '@nodifi/paths/shared/brokerHub.paths';
import {
  BrokerHubCommercialFinanceIndustryPageContent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useBrokerHubContext,
} from '@nodifi/ui';
import { useCallback } from 'react';
import { redirect, useNavigate, useParams } from 'react-router';

const CommercialFinanceIndustryKnowledge = () => {
  const navigate = useNavigate();
  const { industry: industryParam } = useParams();
  const { reset, industry, classification } = useBrokerHubContext();

  const handleNavigateBack = useCallback(() => {
    reset();
    navigate(paths.brokerHub.href());
  }, [reset, navigate]);

  if (!classification) {
    return redirect(paths.brokerHub.lmgCommercialFinanceKnowledge.href());
  }

  return (
    <PageContainer size={industry ? 'xl' : 'sm'} disableGutters={false}>
      <Stack sx={{ height: '100%' }}>
        <PageHeader>
          <PageTitle
            startAdornment={industryParam && <NavigationBack label="Broker Hub" onClick={() => handleNavigateBack()} />}
            title="LMG Commercial Finance Knowledge"
          />
        </PageHeader>

        <PageContent>
          <BrokerHubCommercialFinanceIndustryPageContent industryParam={industryParam} />
        </PageContent>
      </Stack>
    </PageContainer>
  );
};

export default CommercialFinanceIndustryKnowledge;
