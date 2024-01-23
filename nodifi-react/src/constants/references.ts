import { NodifiEnumValuesRelationship } from '@/types/enums';
import { t } from 'i18next';

export const ReferenceBaseTypes = {
  Accountant: 'Accountant',
  Business: 'Business',
  Landlord: 'Landlord',
  Personal: 'Personal',
} as const;

export const RelationshipOptions = new Map([
  [ReferenceBaseTypes.Accountant, [t(NodifiEnumValuesRelationship.Accountant)]],
  [ReferenceBaseTypes.Business, [t(NodifiEnumValuesRelationship.Trade), t(NodifiEnumValuesRelationship.WorkColleague)]],
  [ReferenceBaseTypes.Personal, [t(NodifiEnumValuesRelationship.Friend), t(NodifiEnumValuesRelationship.FamilyMember)]],
  [
    ReferenceBaseTypes.Landlord,
    [t(NodifiEnumValuesRelationship.LandlordREAgent), t(NodifiEnumValuesRelationship.LandlordPrivate)],
  ],
]);

export const GroupedReferenceType = {
  [NodifiEnumValuesRelationship.Accountant]: 'Accountant',
  [NodifiEnumValuesRelationship.LandlordPrivate]: 'Landlord',
  [NodifiEnumValuesRelationship.LandlordREAgent]: 'Landlord',
  [NodifiEnumValuesRelationship.Trade]: 'Business',
  [NodifiEnumValuesRelationship.WorkColleague]: 'Business',
  [NodifiEnumValuesRelationship.Friend]: 'Personal',
  [NodifiEnumValuesRelationship.FamilyMember]: 'Personal',
} as const;
