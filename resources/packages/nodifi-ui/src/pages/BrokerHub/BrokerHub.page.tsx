import { BrokerHubCards, PageContainer, PageHeader, PageTitle } from '../../components';
import { Contact } from '../../types';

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
export default BrokerHubPage;
