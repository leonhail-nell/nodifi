import { t } from '@nodifi/i18n';
import {
  NodifiEnumValuesEmploymentJobStatus,
  NodifiEnumValuesFrequency,
  NodifiEnumValuesIncomeSituation,
} from '@nodifi/types';

export const EmploymentJobStatusOptions = [
  {
    value: NodifiEnumValuesEmploymentJobStatus.FullTime,
    label: t(NodifiEnumValuesEmploymentJobStatus.FullTime, { ns: 'kinds' }),
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.PartTime,
    label: t(NodifiEnumValuesEmploymentJobStatus.PartTime, { ns: 'kinds' }),
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.Casual,
    label: t(NodifiEnumValuesEmploymentJobStatus.Casual, { ns: 'kinds' }),
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.Contract,
    label: t(NodifiEnumValuesEmploymentJobStatus.Contract, { ns: 'kinds' }),
  },
];

export const SelfEmployedEmploymentJobStatusOptions = [
  {
    value: NodifiEnumValuesEmploymentJobStatus.SelfEmployedSoleTrader,
    label: t(NodifiEnumValuesEmploymentJobStatus.SelfEmployedSoleTrader, { ns: 'kinds' }),
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.SelfEmployedCompany,
    label: t(NodifiEnumValuesEmploymentJobStatus.SelfEmployedCompany, { ns: 'kinds' }),
  },
  {
    value: NodifiEnumValuesEmploymentJobStatus.SelfEmployedOther,
    label: t(NodifiEnumValuesEmploymentJobStatus.SelfEmployedOther, { ns: 'kinds' }),
  },
];

export const IncomeSituationOptions = [
  {
    value: NodifiEnumValuesIncomeSituation.Current,
    label: t(NodifiEnumValuesIncomeSituation.Current, { ns: 'incomeSituationTypes' }),
  },
  {
    value: NodifiEnumValuesIncomeSituation.Secondary,
    label: t(NodifiEnumValuesIncomeSituation.Secondary, { ns: 'incomeSituationTypes' }),
  },
  {
    value: NodifiEnumValuesIncomeSituation.Previous,
    label: t(NodifiEnumValuesIncomeSituation.Previous, { ns: 'incomeSituationTypes' }),
  },
];

export const AddIncomeFormDefaults = (person?: string, defaultToSecondary?: boolean) => ({
  kind: '',
  situation:
    (defaultToSecondary ?? false) ? NodifiEnumValuesIncomeSituation.Secondary : NodifiEnumValuesIncomeSituation.Current,
  individualIncomeDetails: {
    incomeAmount: '',
    incomePeriod: null,
    noIncomeReason: null,
    additionalComments: '',
    otherBenefitDescription: '',
  },
  individualIncome: {
    startDate: null,
    endDate: null,
    onProbation: null,
    employmentStatus: null,
    jobTitle: '',
  },
  individualIncomeBusinessDetails: {
    businessName: '',
    natureOfBusiness: '',
    abn: '',
    gstRegistered: null,
    gstDateRegistered: null,
    address: {
      placeId: undefined,
      streetNumber: '',
      streetName: '',
      streetType: '',
      suburb: '',
      state: '',
      postcode: '',
      fullAddress: undefined,
    },
  },
  individualIncomeEmployerDetails: {
    employerName: '',
    abn: '',
    natureOfBusiness: '',
    address: {
      placeId: undefined,
      streetNumber: '',
      streetName: '',
      streetType: '',
      suburb: '',
      state: '',
      postcode: '',
      fullAddress: undefined,
    },
    contactPerson: {
      name: '',
      landline: '',
      directMobile: '',
    },
    baseSalary: {
      netStandardPay: '',
      incomePeriod: null,
      grossAnnualIncome: '',
    },
    additionalPackageElements: {
      overtimePay: '',
      bonus: '',
      commission: '',
      workAllowance: '',
    },
  },
  individualIncomeBaseSalary: {
    netStandardPay: '',
    incomePeriod: null,
    grossAnnualIncome: '',
    netMonthlyAmount: '',
  },
  individualIncomeAdditionalPackage: {
    overtimePay: '',
    bonus: '',
    commission: '',
    workAllowance: '',
  },
  propertyAddress: {
    placeId: undefined,
    streetNumber: '',
    streetName: '',
    streetType: '',
    suburb: '',
    state: '',
    postcode: '',
    fullAddress: undefined,
  },
  individualIncomeRentalAssetDetails: {
    assignedTo: [person],
    assetValue: '',
    ownedOutright: null,
    liabilityDetails: [],
  },
  incomeSplit: {
    splitRentalIncome: null,
    primaryPerson: {
      amount: '',
      percentage: '',
    },
  },
});

export const AddEmploymentFormDefaults = {
  kind: '',
  situation: NodifiEnumValuesIncomeSituation.Previous,
  individualIncomeDetails: {
    incomeAmount: '',
    incomePeriod: null,
    noIncomeReason: null,
    additionalComments: '',
    otherBenefitDescription: '',
  },
  individualIncome: {
    startDate: null,
    endDate: null,
    onProbation: null,
    employmentStatus: null,
    jobTitle: '',
  },
  individualIncomeBusinessDetails: {
    businessName: '',
    natureOfBusiness: '',
    abn: '',
    gstRegistered: null,
    gstDateRegistered: null,
    address: {
      placeId: undefined,
      streetNumber: '',
      streetName: '',
      streetType: '',
      suburb: '',
      state: '',
      postcode: '',
      fullAddress: undefined,
    },
  },
  individualIncomeEmployerDetails: {
    employerName: '',
    abn: '',
    natureOfBusiness: '',
    address: {
      placeId: undefined,
      streetNumber: '',
      streetName: '',
      streetType: '',
      suburb: '',
      state: '',
      postcode: '',
      fullAddress: undefined,
    },
    contactPerson: {
      name: '',
      landline: '',
      directMobile: '',
    },
    baseSalary: {
      netStandardPay: '',
      incomePeriod: null,
      grossAnnualIncome: '',
    },
    additionalPackageElements: {
      overtimePay: '',
      bonus: '',
      commission: '',
      workAllowance: '',
    },
  },
  individualIncomeBaseSalary: {
    netStandardPay: '',
    incomePeriod: null,
    grossAnnualIncome: '',
    netMonthlyAmount: '',
  },
  individualIncomeAdditionalPackage: {
    overtimePay: '',
    bonus: '',
    commission: '',
    workAllowance: '',
  },
  propertyAddress: {
    placeId: undefined,
    streetNumber: '',
    streetName: '',
    streetType: '',
    suburb: '',
    state: '',
    postcode: '',
    fullAddress: undefined,
  },
  individualIncomeRentalAssetDetails: {
    assignedTo: [],
    assetValue: '',
    ownedOutright: null,
    liabilityDetails: [],
  },
  incomeSplit: {
    splitRentalIncome: null,
    primaryPerson: {
      amount: '',
      percentage: '',
    },
  },
};

export const EditIncomeFormDefaults = {
  kind: '',
  situation: NodifiEnumValuesIncomeSituation.Current,
  individualIncomeDetails: {
    incomeAmount: '',
    incomePeriod: null,
    noIncomeReason: null,
    additionalComments: '',
    otherBenefitDescription: '',
  },
  individualIncome: {
    startDate: null,
    endDate: null,
    onProbation: null,
    employmentStatus: null,
    jobTitle: '',
  },
  individualIncomeBusinessDetails: {
    businessName: '',
    natureOfBusiness: '',
    abn: '',
    gstRegistered: null,
    gstDateRegistered: null,
    address: {
      placeId: undefined,
      streetNumber: '',
      streetName: '',
      streetType: '',
      suburb: '',
      state: '',
      postcode: '',
      fullAddress: undefined,
    },
  },
  individualIncomeEmployerDetails: {
    employerName: '',
    abn: '',
    natureOfBusiness: '',
    address: {
      placeId: undefined,
      streetNumber: '',
      streetName: '',
      streetType: '',
      suburb: '',
      state: '',
      postcode: '',
      fullAddress: undefined,
    },
    contactPerson: {
      name: '',
      landline: '',
      directMobile: '',
    },
    baseSalary: {
      netStandardPay: '',
      incomePeriod: null,
      grossAnnualIncome: '',
    },
    additionalPackageElements: {
      overtimePay: '',
      bonus: '',
      commission: '',
      workAllowance: '',
    },
  },
  individualIncomeBaseSalary: {
    netStandardPay: '',
    incomePeriod: null,
    grossAnnualIncome: '',
    netMonthlyAmount: '',
  },
  individualIncomeAdditionalPackage: {
    overtimePay: '',
    bonus: '',
    commission: '',
    workAllowance: '',
  },
  propertyAddress: {
    placeId: undefined,
    streetNumber: '',
    streetName: '',
    streetType: '',
    suburb: '',
    state: '',
    postcode: '',
    fullAddress: undefined,
  },
  individualIncomeRentalAssetDetails: {
    assignedTo: [],
    assetValue: '',
    ownedOutright: null,
    liabilityDetails: [],
  },
  incomeSplit: {
    splitRentalIncome: null,
    primaryPerson: {
      amount: '',
      percentage: '',
    },
  },
};

export const incomeFrequencyOptions = [
  {
    value: NodifiEnumValuesFrequency.Weekly,
    label: NodifiEnumValuesFrequency.Weekly,
  },
  {
    value: NodifiEnumValuesFrequency.Fortnightly,
    label: NodifiEnumValuesFrequency.Fortnightly,
  },
  {
    value: NodifiEnumValuesFrequency.Monthly,
    label: NodifiEnumValuesFrequency.Monthly,
  },
  {
    value: NodifiEnumValuesFrequency.Annual,
    label: NodifiEnumValuesFrequency.Annual,
  },
] as const;
