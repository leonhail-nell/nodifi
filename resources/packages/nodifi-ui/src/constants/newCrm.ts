import { NodifiEnumKindsBusiness } from '@nodifi/types';

export const BusinessTypes = {
  [NodifiEnumKindsBusiness.Business]: 'Business',
  [NodifiEnumKindsBusiness.Company]: 'Company',
  [NodifiEnumKindsBusiness.Partnership]: 'Partnership',
  [NodifiEnumKindsBusiness.Trust]: 'Trust',
} as const;
