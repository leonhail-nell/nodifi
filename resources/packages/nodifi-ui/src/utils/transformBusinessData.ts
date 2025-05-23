import { TypeOfNodifiEnumKindsBusiness } from '@nodifi/types';
import { CommercialEntitySchemaType } from '../schemas';

export const transformBusinessDataResponse = (
  data: App.ApplicationForms.Data.Responses.BusinessData
): CommercialEntitySchemaType & { availableReports: App.Equifax.Data.ProductData[] } => {
  return {
    id: data.id,
    entityType: data.entityType?.id ? (data.entityType.id as TypeOfNodifiEnumKindsBusiness) : null,
    trustType: data.trustType,
    abn: data.abn,
    acn: data.acn,
    legalEntityName: data.legalEntityName,
    businessName: data.businessName,
    industry: data.industry,
    address: data.address
      ? {
          placeId: data.address.id ?? undefined,
          streetNumber: data.address.streetNumber,
          streetName: data.address.streetName,
          streetType: data.address.streetType,
          suburb: data.address.suburb,
          state: data.address.state?.toString(),
          postcode: data.address.postcode,
          fullAddress: data.address.fullAddress,
        }
      : {
          placeId: undefined,
          streetNumber: '',
          streetName: '',
          streetType: '',
          suburb: '',
          state: '',
          postcode: '',
          fullAddress: undefined,
        },
    website: data.website,
    abnRegistrationDate: data.abnRegistrationDate ? new Date(data.abnRegistrationDate) : null,
    gstRegistrationDate: data.gstRegistrationDate ? new Date(data.gstRegistrationDate) : null,
    businessNotes: data.businessNotes,
    purpose: '',
    selectExisting: false,
    financialScorecardId: data.financialScorecardId,
    availableReports: data.availableReports,
  };
};
