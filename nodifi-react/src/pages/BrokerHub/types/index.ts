import { Contact } from '@/components';
import { ReactNode } from 'react';

export interface TabPanelProps {
  children?: ReactNode;
  index: number;
  value: number;
}

export interface AppLoanTypeChipProp {
  tag: string;
}

export interface ResourcesProps {
  boxFolderId: string;
}

export interface LenderResourcesSearchProps {
  onChange: (term: string) => void;
  resultCount: number;
  sx?: object;
}

export interface IndividualContactsData {
  [key: string]: Contact[];
}

export interface IndividualContactsProps {
  keys: string[];
  data: IndividualContactsData;
}

export interface BusinessContactsProps {
  abn?: string;
  acn?: string;
  brokerSupport: Contact[];
  customerSupport: Contact[];
}
