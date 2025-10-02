import { NodifiEnumKindsPart } from '@nodifi/types';

export const PeopleSubTabs = {
  Details: 'Details',
  Employment: 'Employment',
} as const;

export const FullDetailsParts = [
  NodifiEnumKindsPart.Applicant,
  NodifiEnumKindsPart.Director,
  NodifiEnumKindsPart.Guarantor,
  NodifiEnumKindsPart.NonBorrowingSpouse,
  NodifiEnumKindsPart.Partner,
  NodifiEnumKindsPart.Trustee,
];

export const BasicDetailsParts = [NodifiEnumKindsPart.BeneficialOwner];
