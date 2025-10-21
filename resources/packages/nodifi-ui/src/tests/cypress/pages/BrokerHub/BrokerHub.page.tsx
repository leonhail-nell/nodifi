import { Contact } from '@nodifi/types';
import { BrokerHubCards, PageContainer, PageHeader, PageTitle } from '../../../../components';

export interface IndividualContactsData {
  [key: string]: Contact[];
}

export interface BusinessContactsProps {
  abn?: string;
  acn?: string;
  brokerSupport: Contact[];
  customerSupport: Contact[];
}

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
