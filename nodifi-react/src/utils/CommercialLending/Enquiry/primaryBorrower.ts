import { CommercialEntitySchemaType } from '@/components';
import { TypeOfNodifiBrokerBibleEnumsIndustry, TypeOfNodifiEnumKindsBusiness } from '@/types/enums';

export const transformPrimaryBorrowerForMutation = (data: CommercialEntitySchemaType) => {
  return {
    id: data?.id,
    entityType: data.entityType as TypeOfNodifiEnumKindsBusiness,
    abn: data.abn,
    acn: data.abn,
    legalEntityName: data.legalEntityName,
    businessName: data.businessName,
    industry: data.industry as TypeOfNodifiBrokerBibleEnumsIndustry,
    placeId: data.address?.placeId,
    streetNumber: data.address?.streetNumber,
    streetName: data.address?.streetName ?? '',
    streetType: data.address?.streetType ?? '',
    suburb: data.address?.suburb ?? '',
    state: data.address?.state ?? '',
    postcode: data.address?.postcode ?? '',
    fullAddress: data.address?.fullAddress,
    website: data.website,
    abnRegistrationDate: data.abnRegistrationDate,
    gstRegistrationDate: data.gstRegistrationDate,
    businessNotes: data.businessNotes,
  };
};
