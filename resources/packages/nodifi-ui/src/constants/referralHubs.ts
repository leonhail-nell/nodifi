import { EnumsReferralHubsReferralHubLoanType } from '@/types/enums';

export const availabilityTypes = {
  open: 'Open',
  closed: 'Closed',
} as const;

export const referralHubAvailabilityOptions = [
  { label: 'Open - Available for referrals', value: availabilityTypes.open },
  { label: 'Closed - Do not receive new referrals', value: availabilityTypes.closed },
];

export const ReferralTypesMenuOptions = [
  {
    label: EnumsReferralHubsReferralHubLoanType.ConsumerAsset,
    value: EnumsReferralHubsReferralHubLoanType.ConsumerAsset,
  },
  {
    label: EnumsReferralHubsReferralHubLoanType.CommercialAsset,
    value: EnumsReferralHubsReferralHubLoanType.CommercialAsset,
  },
  {
    label: EnumsReferralHubsReferralHubLoanType.BusinessFunding,
    value: EnumsReferralHubsReferralHubLoanType.BusinessFunding,
  },
  {
    label: EnumsReferralHubsReferralHubLoanType.PersonalLoan,
    value: EnumsReferralHubsReferralHubLoanType.PersonalLoan,
  },
] as const;

export const ReferralHubDefaultFilter = {
  name: undefined,
  loanTypes: [],
  hasAgreement: false,
};
