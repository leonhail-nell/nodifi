import { Contact } from '@nodifi/types';

export interface IndividualContactsData {
  [key: string]: Contact[];
}

export interface BusinessContactsProps {
  abn?: string;
  acn?: string;
  brokerSupport: Contact[];
  customerSupport: Contact[];
}
