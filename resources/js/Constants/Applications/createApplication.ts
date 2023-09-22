import { type Option } from '@/Components/CreateApplication/CreateApplicationSelector.vue';
import { NodifiEnumValuesAppLoanType, NodifiEnumValuesApplicationType } from '@/Types';
import { features } from './../../Services/features';

export function loanTypes(user: App.Data.UserData): Option[] {
  return [
    {
      display: NodifiEnumValuesAppLoanType.CommercialAsset,
      value: NodifiEnumValuesAppLoanType.CommercialAsset,
      hide: !features.selectAppCommercialAsset(user),
    },
    {
      display: NodifiEnumValuesAppLoanType.ConsumerAsset,
      value: NodifiEnumValuesAppLoanType.ConsumerAsset,
      hide: !features.selectAppConsumerAsset(user),
    },
    {
      display: NodifiEnumValuesAppLoanType.BusinessFunding,
      value: NodifiEnumValuesAppLoanType.BusinessFunding,
      hide: !features.selectAppCommercialFunding(user),
    },
    {
      display: NodifiEnumValuesAppLoanType.PersonalLoan,
      value: NodifiEnumValuesAppLoanType.PersonalLoan,
      hide: !features.selectAppConsumerPersonal(user),
    },
  ];
}

export const ConsumerApplicantType: Option[] = [
  {
    display: 'Individual Loan for Single Applicant',
    value: NodifiEnumValuesApplicationType.ConsumerIndividual,
  },
  {
    display: 'Individual Loan & Non-Borrowing Spouse Single Applicant',
    value: NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse,
  },
  {
    display: 'Joint Loan with Two Applicants',
    value: NodifiEnumValuesApplicationType.ConsumerJoint,
  },
];

export const BusinessApplicantType: Option[] = [
  {
    display: 'Company Entity',
    value: NodifiEnumValuesApplicationType.CommercialCompany,
  },
  {
    display: 'Partnership Entity',
    value: NodifiEnumValuesApplicationType.CommercialPartnership,
  },
  {
    display: 'Sole Trader',
    value: NodifiEnumValuesApplicationType.CommercialSoleTrader,
  },
  {
    display: 'Trust Company Trustee',
    value: NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee,
  },
  {
    display: 'PAYG Chattel Mortgage',
    value: NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage,
  },
  {
    display: 'Trust Individual Trustee',
    value: NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee,
  },
];
