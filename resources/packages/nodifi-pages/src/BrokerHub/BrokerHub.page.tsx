import { Contact } from '@nodifi/types';
import { BrokerHubCards, PageContainer, PageHeader, PageTitle } from '@nodifi/ui';
export interface IndividualContactsData {
  [key: string]: Contact[];
}

export interface BusinessContactsProps {
  abn?: string;
  acn?: string;
  brokerSupport: Contact[];
  customerSupport: Contact[];
}

const BrokerHubPage = () => {
  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle title="Broker Hub" />
      </PageHeader>
      <BrokerHubCards />
    </PageContainer>
  );
};

export default BrokerHubPage;
