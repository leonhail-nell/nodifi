import { AbnBusinessDetailsKeyName, AbnTabItem } from '../constants';

export type Option = {
  id: string | number;
  value: string;
  text?: string;
};

export type KeyOfAbnBusinessDetailsKeyName = keyof typeof AbnBusinessDetailsKeyName;
export type TypeOfAbnBusinessDetailsKeyName = (typeof AbnBusinessDetailsKeyName)[KeyOfAbnBusinessDetailsKeyName];

export type AbnBusinessDetails = {
  text: string;
  key: keyof App.Nodifi.Abr.Data.BusinessEntity;
  keyName: TypeOfAbnBusinessDetailsKeyName;
};

export type KeyofAbnTabItem = keyof typeof AbnTabItem;
export type TypeofAbnTabItem = (typeof AbnTabItem)[KeyofAbnTabItem];

export type BusinessEntityData = App.Nodifi.Abr.Data.Identifier &
  App.Nodifi.Abr.Data.EntityStatus &
  App.Nodifi.Abr.Data.EntityType &
  App.Nodifi.Abr.Data.GoodsAndServicesTax &
  App.Nodifi.Abr.Data.IndividualName &
  App.Nodifi.Abr.Data.OrganisationName &
  App.Nodifi.Abr.Data.AddressDetails &
  App.Nodifi.Abr.Data.AddressFull &
  App.Nodifi.Abr.Data.Registration;
