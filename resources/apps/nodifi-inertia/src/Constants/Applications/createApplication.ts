import { features } from '@/Services/features';
import { type Option } from '@/Types';
import { NodifiEnumValuesAppLoanType, NodifiEnumValuesApplicationType } from '@nodifi/types';

export function loanTypes(user: App.Data.UserData): Array<Option> {
  return [
    {
      id: NodifiEnumValuesAppLoanType.CommercialAsset,
      value: NodifiEnumValuesAppLoanType.CommercialAsset,
      isHidden: !features.selectAppCommercialAsset(user),
    },
    {
      id: NodifiEnumValuesAppLoanType.ConsumerAsset,
      value: NodifiEnumValuesAppLoanType.ConsumerAsset,
      isHidden: !features.selectAppConsumerAsset(user),
    },
    {
      id: NodifiEnumValuesAppLoanType.BusinessFunding,
      value: NodifiEnumValuesAppLoanType.BusinessFunding,
      isHidden: !features.selectAppCommercialFunding(user),
    },
    {
      id: NodifiEnumValuesAppLoanType.PersonalLoan,
      value: NodifiEnumValuesAppLoanType.PersonalLoan,
      isHidden: !features.selectAppConsumerPersonal(user),
    },
  ];
}

export const ConsumerApplicantType: Option[] = [
  {
    value: 'Individual Loan for Single Applicant',
    id: NodifiEnumValuesApplicationType.ConsumerIndividual,
  },
  {
    value: 'Individual Loan & Non-Borrowing Spouse Single Applicant',
    id: NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse,
  },
  {
    value: 'Joint Loan with Two Applicants',
    id: NodifiEnumValuesApplicationType.ConsumerJoint,
  },
];

export const BusinessApplicantType: Option[] = [
  {
    value: 'Company Entity',
    id: NodifiEnumValuesApplicationType.CommercialCompany,
  },
  {
    value: 'Partnership Entity',
    id: NodifiEnumValuesApplicationType.CommercialPartnership,
  },
  {
    value: 'Sole Trader',
    id: NodifiEnumValuesApplicationType.CommercialSoleTrader,
  },
  {
    value: 'Trust Company Trustee',
    id: NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee,
  },
  {
    value: 'PAYG Chattel Mortgage',
    id: NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage,
  },
  {
    value: 'Trust Individual Trustee',
    id: NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee,
  },
];
