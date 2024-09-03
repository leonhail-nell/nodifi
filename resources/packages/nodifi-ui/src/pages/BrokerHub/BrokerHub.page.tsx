import { BrokerHubCards, PageContainer, PageHeader, PageTitle } from '@/components';

export const BrokerHubPage = () => {
  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <PageTitle title="Broker Hub" />
      </PageHeader>
      <BrokerHubCards />
    </PageContainer>
  );
};
