export type AbnBusinessDetails = {
  text: string;
  key: keyof App.Nodifi.Abr.Data.BusinessEntity;
  keyName: string;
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
