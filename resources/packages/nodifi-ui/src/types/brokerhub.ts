import { Contact } from './common';

export interface IndividualContactsData {
  [key: string]: Contact[];
}

export interface BusinessContactsProps {
  abn?: string;
  acn?: string;
  brokerSupport: Contact[];
  customerSupport: Contact[];
}
