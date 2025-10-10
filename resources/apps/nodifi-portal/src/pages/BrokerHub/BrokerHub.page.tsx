import { Contact } from '@nodifi/types';
import { BrokerHubCards, PageContainer, PageHeader, PageTitle } from '@nodifi/ui';

export interface AppLoanTypeChipProp {
  tag: string;
}

export interface ResourcesProps {
  boxFolderId: string;
}

export interface IndividualContactsData {
  [key: string]: Contact[];
}

export interface IndividualContactsProps {
  contacts: IndividualContactsData;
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
