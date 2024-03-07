// TODO: Swap these enums and move the constant to its folder once the BE part is ready.

export const EquifaxReportTypeEnum = {
  WhatIf: 'What If',
  Behavioural: 'Behavioural',
} as const;
export type KeyOfEquifaxReportTypeEnum = keyof typeof EquifaxReportTypeEnum;
export type TypeOfEquifaxReportTypeEnum = (typeof EquifaxReportTypeEnum)[KeyOfEquifaxReportTypeEnum];

export const EquifaxPermissionTypeEnum = {
  ConsumerCommercial: 'Consumer + Commercial',
  CommercialConsumer: 'Commercial + Consumer',
} as const;
export type KeyOfEquifaxPermissionTypeEnum = keyof typeof EquifaxPermissionTypeEnum;
export type TypeOfEquifaxPermissionTypeEnum = (typeof EquifaxPermissionTypeEnum)[KeyOfEquifaxPermissionTypeEnum];

export const EquifaxScorecardIDsEnum = {
  OneScore: 'One Score',
  Comprehensive: 'Comprehensive',
  NegativeData: 'Negative Data',
  Veda: 'Veda 1.1',
} as const;
export type KeyOfEquifaxScorecardIDsEnum = keyof typeof EquifaxScorecardIDsEnum;
export type TypeOfEquifaxScorecardIDsEnum = (typeof EquifaxScorecardIDsEnum)[KeyOfEquifaxScorecardIDsEnum];

export const EquifaxConsumerAccountTypeEnum = {
  AL: 'AL',
  BF: 'BF',
  BT: 'BT',
  CC: 'CC',
  CA: 'CA',
  OD: 'OD',
  PF: 'PF',
  PR: 'PR',
  RE: 'RE',
  RM: 'RM',
  TC: 'TC',
  UA: 'UA',
  AO: 'AO',
} as const;
export type KeyOfEquifaxConsumerAccountTypeEnum = keyof typeof EquifaxConsumerAccountTypeEnum;
export type TypeOfEquifaxConsumerAccountTypeEnum =
  (typeof EquifaxConsumerAccountTypeEnum)[KeyOfEquifaxConsumerAccountTypeEnum];

export const EquifaxCommercialAccountTypeEnum = {
  BF: 'BF',
  BS: 'BS',
  CD: 'CD',
  CH: 'CH',
  CP: 'CP',
  CR: 'CR',
  D: 'D',
} as const;
export type KeyOfEquifaxCommercialAccountTypeEnum = keyof typeof EquifaxCommercialAccountTypeEnum;
export type TypeOfEquifaxCommercialAccountTypeEnum =
  (typeof EquifaxCommercialAccountTypeEnum)[KeyOfEquifaxCommercialAccountTypeEnum];

export const EquifaxReportMethodEnum = {
  PersonalDetails: 'Personal Details',
  FileNumber: 'File Number',
} as const;
export type KeyOfEquifaxReportMethodEnum = keyof typeof EquifaxReportMethodEnum;
export type TypeOfEquifaxReportMethodEnum = (typeof EquifaxReportMethodEnum)[KeyOfEquifaxReportMethodEnum];

export const equifaxConsumerAccountTypeOptions = [
  { value: EquifaxConsumerAccountTypeEnum.AL, label: 'Auto Loan' },
  { value: EquifaxConsumerAccountTypeEnum.BF, label: 'Buy Now Pay Later Facility' },
  { value: EquifaxConsumerAccountTypeEnum.BT, label: 'Buy Now Pay Later Transaction' },
  { value: EquifaxConsumerAccountTypeEnum.CC, label: 'Continuing Credit Contract' },
  { value: EquifaxConsumerAccountTypeEnum.CA, label: 'Charge Card' },
  { value: EquifaxConsumerAccountTypeEnum.OD, label: 'Overdraft' },
  { value: EquifaxConsumerAccountTypeEnum.PF, label: 'Personal Loan (fixed term)' },
  { value: EquifaxConsumerAccountTypeEnum.PR, label: 'Personal Loan (revolving)' },
  { value: EquifaxConsumerAccountTypeEnum.RE, label: 'Equipment Hire or Rental' },
  { value: EquifaxConsumerAccountTypeEnum.RM, label: 'Real Property Mortgage' },
  { value: EquifaxConsumerAccountTypeEnum.TC, label: 'Telecommunications Services' },
  { value: EquifaxConsumerAccountTypeEnum.UA, label: 'Utilities' },
  { value: EquifaxConsumerAccountTypeEnum.AO, label: 'All Other Account Types' },
];

export const equifaxCommercialAccountTypeOptions = [
  { value: EquifaxCommercialAccountTypeEnum.BF, label: 'Bridging Finance' },
  { value: EquifaxCommercialAccountTypeEnum.BS, label: 'Bill of Sale' },
  { value: EquifaxCommercialAccountTypeEnum.CD, label: 'Cash On Delivery' },
  { value: EquifaxCommercialAccountTypeEnum.CH, label: 'Cheque' },
  { value: EquifaxCommercialAccountTypeEnum.CP, label: 'Credit Card' },
  { value: EquifaxCommercialAccountTypeEnum.CR, label: 'Commercial Rental' },
  { value: EquifaxCommercialAccountTypeEnum.D, label: 'Dealership' },
];

export const consentAndReportOptionsOptions = [
  'I have optained written consent to access this individuals credit file on their behalf.',
  'Consent obtained to include consumer and Commercial data',
  'Include trading history (+$10)',
];
