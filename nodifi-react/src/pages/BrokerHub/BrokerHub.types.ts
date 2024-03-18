import { Contact } from '@/components';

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
