import { BrokerHubCards, PageContainer, PageHeader, PageTitle } from '@/components';

export const BrokerHubPage = () => {
  return (
    <PageContainer>
      <PageHeader>
        <PageTitle title="Broker Hub" />
      </PageHeader>
      <BrokerHubCards />
    </PageContainer>
  );
};
