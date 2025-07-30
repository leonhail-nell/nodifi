import { useCallback } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  BrokerHubCommercialFinanceIndustryPageContent,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../components';
import { useBrokerHubContext } from '../../providers';

export const BrokerHubCommercialFinanceIndustryPage = () => {
  const navigate = useNavigate();
  const { industry: industryParam } = useParams();
  const { classification, industry, setLoanType, setIndustry, setClassification } = useBrokerHubContext();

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
export default BrokerHubCommercialFinanceIndustryPage;
