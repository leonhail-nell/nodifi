import { t } from '@nodifi/i18n';
import { NodifiEnumKindsReference, NodifiEnumValuesRelationship } from '@nodifi/types';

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

export const ReferenceFormDefaults = {
  relationship: null,
  businessName: '',
  name: '',
  phone: '',
  email: '',
  address: {
    placeId: '',
    streetNumber: '',
    streetName: '',
    streetType: '',
    suburb: '',
    state: '',
    postcode: '',
    fullAddress: '',
  },
};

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
} as const;

export const referenceTypes = [
  {
    id: NodifiEnumKindsReference.Accountant,
    label: t(NodifiEnumKindsReference.Accountant, { ns: 'kinds' }),
    value: NodifiEnumKindsReference.Accountant,
  },
  {
    id: NodifiEnumKindsReference.Business,
    label: t(NodifiEnumKindsReference.Business, { ns: 'kinds' }),
    value: NodifiEnumKindsReference.Business,
  },
  {
    id: NodifiEnumKindsReference.Landlord,
    label: t(NodifiEnumKindsReference.Landlord, { ns: 'kinds' }),
    value: NodifiEnumKindsReference.Landlord,
  },
  {
    id: NodifiEnumKindsReference.Personal,
    label: t(NodifiEnumKindsReference.Personal, { ns: 'kinds' }),
    value: NodifiEnumKindsReference.Personal,
  },
];

export const ReferencesBrokerEditFormDefaults = {
  kindId: undefined,
  relationship: null,
  businessName: '',
  name: '',
  phone: '',
  email: '',
  address: {
    placeId: '',
    streetNumber: '',
    streetName: '',
    streetType: '',
    suburb: '',
    state: '',
    postcode: '',
    fullAddress: '',
  },
};
