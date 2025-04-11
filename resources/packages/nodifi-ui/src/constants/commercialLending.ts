import {
  EnumsCommercialLendingAnzsicDescription,
  EnumsCommercialLendingConductRating,
  NodifiEnumKindsBusiness,
} from '@nodifi/types';

export const conductRatingOptions = [
  {
    label: EnumsCommercialLendingConductRating.VeryPoor,
    value: EnumsCommercialLendingConductRating.VeryPoor,
  },
  {
    label: EnumsCommercialLendingConductRating.Poor,
    value: EnumsCommercialLendingConductRating.Poor,
  },
  {
    label: EnumsCommercialLendingConductRating.Average,
    value: EnumsCommercialLendingConductRating.Average,
  },
  {
    label: EnumsCommercialLendingConductRating.Good,
    value: EnumsCommercialLendingConductRating.Good,
  },
  {
    label: EnumsCommercialLendingConductRating.Excellent,
    value: EnumsCommercialLendingConductRating.Excellent,
  },
] as const;

export const entityTypeOptions = [
  {
    label: 'Company',
    value: NodifiEnumKindsBusiness.Company,
  },
  {
    label: 'Partnership',
    value: NodifiEnumKindsBusiness.Partnership,
  },
  {
    label: 'Trust',
    value: NodifiEnumKindsBusiness.Trust,
  },
] as const;

export const trustEntityTypeOptions = [
  {
    label: 'Company',
    value: NodifiEnumKindsBusiness.Company,
  },
] as const;

export const industryOptions = Object.values(EnumsCommercialLendingAnzsicDescription).flatMap((value) => ({
  label: value,
  value: value,
}));
