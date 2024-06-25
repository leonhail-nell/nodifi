import { NodifiEnumKindsReference, NodifiEnumValuesRelationship } from '@/types/enums';
import { t } from 'i18next';

export const ReferenceBaseTypes = {
  Accountant: 'Accountant',
  Business: 'Business',
  Landlord: 'Landlord',
  Personal: 'Personal',
} as const;

export const ReferenceBaseTypeKinds = {
  Accountant: NodifiEnumKindsReference.Accountant,
  Business: NodifiEnumKindsReference.Business,
  Landlord: NodifiEnumKindsReference.Landlord,
  Personal: NodifiEnumKindsReference.Personal,
} as const;

export const RelationshipOptions = {
  [NodifiEnumKindsReference.Accountant]: [
    {
      label: t(NodifiEnumValuesRelationship.Accountant),
      value: NodifiEnumValuesRelationship.Accountant,
    },
  ],
  [NodifiEnumKindsReference.Business]: [
    {
      label: t(NodifiEnumValuesRelationship.Trade),
      value: NodifiEnumValuesRelationship.Trade,
    },
    {
      label: t(NodifiEnumValuesRelationship.WorkColleague),
      value: NodifiEnumValuesRelationship.WorkColleague,
    },
  ],
  [NodifiEnumKindsReference.Personal]: [
    {
      label: t(NodifiEnumValuesRelationship.Friend),
      value: NodifiEnumValuesRelationship.Friend,
    },
    {
      label: t(NodifiEnumValuesRelationship.FamilyMember),
      value: NodifiEnumValuesRelationship.FamilyMember,
    },
  ],
  [NodifiEnumKindsReference.Landlord]: [
    {
      label: t(NodifiEnumValuesRelationship.LandlordREAgent),
      value: NodifiEnumValuesRelationship.LandlordREAgent,
    },
    {
      label: t(NodifiEnumValuesRelationship.LandlordPrivate),
      value: NodifiEnumValuesRelationship.LandlordPrivate,
    },
  ],
};

export const GroupedReferenceType = {
  [NodifiEnumValuesRelationship.Accountant]: 'Accountant',
  [NodifiEnumValuesRelationship.LandlordPrivate]: 'Landlord',
  [NodifiEnumValuesRelationship.LandlordREAgent]: 'Landlord',
  [NodifiEnumValuesRelationship.Trade]: 'Business',
  [NodifiEnumValuesRelationship.WorkColleague]: 'Business',
  [NodifiEnumValuesRelationship.Friend]: 'Personal',
  [NodifiEnumValuesRelationship.FamilyMember]: 'Personal',
} as const;
