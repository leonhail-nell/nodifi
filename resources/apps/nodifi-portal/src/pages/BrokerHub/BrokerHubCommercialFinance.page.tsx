import { BrokerHubCommercialFinancePageContent, PageContainer, PageContent, PageTitle } from '@nodifi/ui';

export const BrokerHubCommercialFinancePage = () => {
  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageTitle title="LMG Commercial Finance Knowledge" />
      <PageContent>
        <BrokerHubCommercialFinancePageContent />
      </PageContent>
    </PageContainer>
  );
};
export default BrokerHubCommercialFinancePage;
