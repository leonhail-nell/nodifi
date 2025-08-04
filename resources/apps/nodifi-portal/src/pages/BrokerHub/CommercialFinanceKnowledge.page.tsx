import { BrokerHubCommercialFinancePageContent, PageContainer, PageContent, PageTitle } from '@nodifi/ui';

const CommercialFinanceKnowledge = () => {
  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageTitle title="LMG Commercial Finance Knowledge" />
      <PageContent>
        <BrokerHubCommercialFinancePageContent />
      </PageContent>
    </PageContainer>
  );
};

export default CommercialFinanceKnowledge;
