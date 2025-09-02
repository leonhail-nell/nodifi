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

export const CreditPaperContentDefaults = {
  name: '',
  coverPage: {
    enabled: true,
    expanded: true,
    title: '',
    subtitle: '',
    documentColour: '',
  },
  tableOfContents: {
    enabled: true,
    pageBreak: true,
    expanded: true,
  },
  brokerContactDetails: {
    enabled: true,
    pageBreak: true,
    expanded: true,
    people: [],
    group: {
      id: '',
      name: '',
      phone: '',
      email: '',
      address: '',
      abn: '',
    },
  },
  purpose: {
    enabled: true,
    pageBreak: true,
    expanded: true,
    content: '',
  },
  clientOverview: {
    enabled: true,
    pageBreak: true,
    expanded: true,
    showPrimaryBorrowerDetails: false,
    showBusinessBackground: false,
    showBusinessStrategy: false,
    showManagementExperience: false,
    businessBackground: '',
    businessStrategy: '',
    managementExperience: '',
  },
  consolidatedGroup: {
    enabled: true,
    pageBreak: true,
    expanded: true,
    financialScorecard: false,
    profitability: false,
    cashFlow: false,
    fundingAndDebtServicing: false,
    businessValue: false,
    industryAnalysis: false,
    observations: false,
  },
  businessStructureTree: {
    enabled: true,
    pageBreak: true,
    expanded: true,
    structures: [],
  },
  proposedScenario: {
    enabled: true,
    pageBreak: true,
    expanded: true,
    scenario: '',
    entitySummary: true,
    sourceAndFunds: true,
    debtServicingRatios: true,
    commentary: true,
    facilitiesDetailsBreakdown: true,
  },
  businessDetails: {
    enabled: true,
    pageBreak: true,
    expanded: true,
    businesses: [],
  },
  feasibility: {
    enabled: true,
    pageBreak: true,
    expanded: true,
    businesses: [],
    people: [],
  },
  peopleDetails: {
    enabled: true,
    pageBreak: true,
    expanded: true,
    people: [],
  },
  formulas: {
    enabled: true,
    expanded: true,
  },
};
