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
import { Navigate, useNavigate, useParams } from 'react-router-dom';

const CommercialFinanceIndustryKnowledge = () => {
  const navigate = useNavigate();
  const { industry: industryParam } = useParams();
  const { classification, industry, setLoanType, setIndustry, setClassification } = useBrokerHubContext();

  const handleNavigateBack = useCallback(() => {
    setLoanType(null);
    setIndustry(null);
    setClassification(null);
    navigate(paths.brokerHub.href());
  }, [setLoanType, setIndustry, setClassification, navigate]);

  if (!classification) {
    return <Navigate to={paths.brokerHub.lmgCommercialFinanceKnowledge.href()} />;
  }

  return (
    <PageContainer size={industry ? 'xl' : 'sm'} disableGutters={false}>
      <PageHeader>
        {industryParam && <NavigationBack label="Broker Hub" buttonProps={{ onClick: handleNavigateBack }} />}

        <PageTitle title="LMG Commercial Finance Knowledge" />
      </PageHeader>

      <PageContent>
        <BrokerHubCommercialFinanceIndustryPageContent industryParam={industryParam} />
      </PageContent>
    </PageContainer>
  );
};

export default CommercialFinanceIndustryKnowledge;
