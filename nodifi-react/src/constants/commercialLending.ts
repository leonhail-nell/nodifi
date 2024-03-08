import {
  EnumsCommercialLendingConductRating,
  NodifiBrokerBibleEnumsIndustry,
  NodifiEnumKindsBusiness,
} from '@/types/enums';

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

export const industryOptions = [
  {
    label: NodifiBrokerBibleEnumsIndustry.FinanceBroking,
    value: NodifiBrokerBibleEnumsIndustry.FinanceBroking,
  },
  {
    label: NodifiBrokerBibleEnumsIndustry.Accounting,
    value: NodifiBrokerBibleEnumsIndustry.Accounting,
  },
  {
    label: NodifiBrokerBibleEnumsIndustry.AlliedHealth,
    value: NodifiBrokerBibleEnumsIndustry.AlliedHealth,
  },
  {
    label: NodifiBrokerBibleEnumsIndustry.FinancialPlanning,
    value: NodifiBrokerBibleEnumsIndustry.FinancialPlanning,
  },
  {
    label: NodifiBrokerBibleEnumsIndustry.InsuranceBroking,
    value: NodifiBrokerBibleEnumsIndustry.InsuranceBroking,
  },
  {
    label: NodifiBrokerBibleEnumsIndustry.Legal,
    value: NodifiBrokerBibleEnumsIndustry.Legal,
  },
  {
    label: NodifiBrokerBibleEnumsIndustry.Medical,
    value: NodifiBrokerBibleEnumsIndustry.Medical,
  },
  {
    label: NodifiBrokerBibleEnumsIndustry.Pharmacy,
    value: NodifiBrokerBibleEnumsIndustry.Pharmacy,
  },
  {
    label: NodifiBrokerBibleEnumsIndustry.RealEstate,
    value: NodifiBrokerBibleEnumsIndustry.RealEstate,
  },
  {
    label: NodifiBrokerBibleEnumsIndustry.Specialist,
    value: NodifiBrokerBibleEnumsIndustry.Specialist,
  },
] as const;
