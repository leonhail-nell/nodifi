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
      <PageHeader>
        {industryParam && <NavigationBack label="Broker Hub" onClick={() => handleNavigateBack()} />}
        <PageTitle title="LMG Commercial Finance Knowledge" />
      </PageHeader>

      <PageContent>
        <BrokerHubCommercialFinanceIndustryPageContent industryParam={industryParam} />
      </PageContent>
    </PageContainer>
  );
};

export default CommercialFinanceIndustryKnowledge;
