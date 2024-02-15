import { abnTabItem, abnTableData } from '@/constants';

export type Option = {
  id: string | number;
  value: string;
  text?: string;
};

export interface TableHeaders {
  id: string | number;
  align: 'left' | 'right' | 'center';
  minWidth: string | number;
  text: string;
  field: string;
}

export type KeyofAbnTableData = keyof typeof abnTableData;
export type TypeofAbnTableData = (typeof abnTableData)[KeyofAbnTableData];

export type KeyofAbnTabItem = keyof typeof abnTabItem;
export type TypeofAbnTabItem = (typeof abnTabItem)[KeyofAbnTabItem];

export type TableValue =
  | App.Nodifi.Abr.Data.IdentifierSummary
  | App.Nodifi.Abr.Data.Simple.IndividualName
  | App.Nodifi.Abr.Data.Simple.OrganisationName
  | App.Nodifi.Abr.Data.Simple.Address;

export type TabHeader = {
  text: string;
  dataKey?: keyof App.Nodifi.Abr.Data.BusinessEntity;
  dataField?: keyof BusinessEntityData;
};

export type BusinessEntityData = App.Nodifi.Abr.Data.Identifier &
  App.Nodifi.Abr.Data.EntityStatus &
  App.Nodifi.Abr.Data.EntityType &
  App.Nodifi.Abr.Data.GoodsAndServicesTax &
  App.Nodifi.Abr.Data.IndividualName &
  App.Nodifi.Abr.Data.OrganisationName &
  App.Nodifi.Abr.Data.AddressDetails &
  App.Nodifi.Abr.Data.AddressFull &
  App.Nodifi.Abr.Data.Registration;

export type TabItemsValue = {
  text: string;
  isCopied: {
    id: string;
    value: boolean;
  };
  value: string;
};

export type TabValue = {
  current?: TabItemsValue[] | null;
  historical?: TabItemsValue[] | null;
};
