import { NodifiEnumKindsIncome, NodifiEnumKindsPart } from '@/Types';

export const ApplicationTabs = {
  People: 'People',
  AssetsLiabilities: 'Assets+Liabilities',
  GeneralExpenses: 'General Expenses',
  Purchases: 'Purchases',
  References: 'References',
  Servicing: 'Servicing',
  LoanDetails: 'Loan Details',
} as const;

export const PeopleSubTabs = {
  Details: 'Details',
  Employment: 'Employment',
} as const;

export const IncomeSituations = {
  Current: 'Current',
  Secondary: 'Secondary',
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

export const IncomeRows = {
  Defaults: 'defaults',
  EmploymentJobStatus: 'employment-job-status',
  JobTitle: 'job-title',
  EmployerName: 'employer-name',
  StartDate: 'start-date',
  Time: 'estimated-term-in-months',
  OtherBenefitDescription: 'other-benefit-description',
  IncomeAdditionalComments: 'income-additional-comments',
  RelationshipsAddress: 'relationships-address',
  AdditionalNotes: 'additional-notes',
  NatureOfBusiness: 'nature-of-business',
  BusinessName: 'business-name',
  NoIncomeReason: 'no-income-reason',
} as const;

export const IncomeDetails = {
  IncomeSituation: 'income-situation',
  StartDate: 'start-date',
  EndDate: 'end-date',
  IncomeAmount: 'income-amount',
  IncomePeriod: 'income-period',
  Time: 'time',
  EmploymentOnProbation: 'employment-on-probation',
  EmploymentJobStatus: 'employment-job-status',
  JobTitle: 'job-title',
  EmployerName: 'employer-name',
  Abn: 'abn',
  EmployerAddress: 'employer-address',
  EmploymentContactPerson: 'employment-contact-person',
  EmploymentContactPhone: 'emploument-contact-phone',
  ContactPersonDirectMobile: 'contact-person-direct-mobile',
  NetStandardPay: 'net-standard-pay',
  GrossAnnualIncome: 'gross-annual-income',
  OvertimePayMonthlyNet: 'overtime-pay-monthly-net',
  BonusMonthlyNet: 'bonus-monthly-net',
  CommissionMonthlyNet: 'commission-monthly-net',
  WorkAllowanceNetMonthly: 'work-allowance-net-monthly',
  NatureOfBusiness: 'nature-of-business',
  SelfEmployedGstRegistered: 'self-employed-gst-registered',
  SelfEmployedDateRegisteredGst: 'self-employed-date-registered-gst',
  NetMonthlyAmount: 'net-monthly-amount',
  IncomeVerificationMethod: 'income-verification-method',
  ReportingPeriod: 'reporting-period',
  Depreciation: 'deprecation',
  Revenue: 'revenue',
  ProfitBeforeTaxAnnual: 'profit-before-tac-annual',
  IncomeAddress: 'income-address',
  BenefitAmount: 'benefit-amount',
  NetIncome: 'net-income',
  OtherBenefitDescription: 'other-benefit-description',
  BusinessName: 'business-name',
  AdditionalNotes: 'additional-notes',
  InvestmentIncome: 'investment-income',
  NoIncomeReason: 'no-income-reason',
} as const;

export const IncomeDisplayType = {
  Rows: 'rows',
  Details: 'details',
} as const;

export const IncomeConfiguration = {
  [NodifiEnumKindsIncome.Income]: {
    rows: [],
    details: [],
  },
  [NodifiEnumKindsIncome.PAYGEmployment]: {
    rows: [IncomeRows.EmploymentJobStatus, IncomeRows.EmployerName, IncomeRows.JobTitle],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.Time,
      IncomeDetails.EmploymentOnProbation,
      IncomeDetails.EmploymentJobStatus,
      IncomeDetails.JobTitle,
      IncomeDetails.EmployerName,
      IncomeDetails.Abn,
      IncomeDetails.IncomeAddress,
      IncomeDetails.EmploymentContactPerson,
      IncomeDetails.EmploymentContactPhone,
      IncomeDetails.ContactPersonDirectMobile,
      IncomeDetails.NetStandardPay,
      IncomeDetails.IncomePeriod,
      IncomeDetails.GrossAnnualIncome,
      IncomeDetails.OvertimePayMonthlyNet,
      IncomeDetails.BonusMonthlyNet,
      IncomeDetails.CommissionMonthlyNet,
      IncomeDetails.WorkAllowanceNetMonthly,
    ],
  },
  [NodifiEnumKindsIncome.Dividends]: {
    rows: [IncomeRows.Defaults],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.IncomeAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.FamilyAllowance]: {
    rows: [IncomeRows.OtherBenefitDescription],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.IncomeAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.AgePension]: {
    rows: [IncomeRows.OtherBenefitDescription],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.CarerAllowance]: {
    rows: [IncomeRows.OtherBenefitDescription],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.ChildCareBenefit]: {
    rows: [IncomeRows.OtherBenefitDescription],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.DefenceServicePension]: {
    rows: [IncomeRows.OtherBenefitDescription],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.DisabilitySupportPension]: {
    rows: [IncomeRows.OtherBenefitDescription],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.FamilyTaxBenefit]: {
    rows: [IncomeRows.OtherBenefitDescription],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.Newstart]: {
    rows: [IncomeRows.OtherBenefitDescription],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.OtherBenefits]: {
    rows: [IncomeRows.OtherBenefitDescription],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.Time,
      IncomeDetails.NetIncome,
      IncomeDetails.IncomePeriod,
      IncomeDetails.OtherBenefitDescription,
    ],
  },
  [NodifiEnumKindsIncome.ParentingPayments]: {
    rows: [IncomeRows.OtherBenefitDescription],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.WidowsAllowance]: {
    rows: [IncomeRows.OtherBenefitDescription],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.YouthAllowance]: {
    rows: [IncomeRows.OtherBenefitDescription],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.ChildSupport]: {
    rows: [],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.CompanyDirector]: {
    rows: [],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.BusinessName,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
    ],
  },
  [NodifiEnumKindsIncome.PrivatePension]: {
    rows: [],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.Superannuation]: {
    rows: [],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.BenefitAmount,
      IncomeDetails.IncomePeriod,
    ],
  },
  [NodifiEnumKindsIncome.OtherInvestment]: {
    rows: [IncomeRows.IncomeAdditionalComments],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.Time,
      IncomeDetails.NetIncome,
      IncomeDetails.IncomePeriod,
      IncomeDetails.AdditionalNotes,
    ],
  },
  [NodifiEnumKindsIncome.RentalIncome]: {
    rows: [IncomeRows.RelationshipsAddress],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.InvestmentIncome,
      IncomeDetails.IncomePeriod,
      IncomeDetails.IncomeAddress,
    ],
  },
  [NodifiEnumKindsIncome.NoIncome]: {
    rows: [IncomeRows.NoIncomeReason, IncomeRows.AdditionalNotes],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.NoIncomeReason,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.Time,
      IncomeDetails.AdditionalNotes,
    ],
  },
  [NodifiEnumKindsIncome.IncomeProtectionPayment]: {
    rows: [IncomeRows.AdditionalNotes],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.Time,
      IncomeDetails.NetIncome,
      IncomeDetails.IncomePeriod,
      IncomeDetails.AdditionalNotes,
    ],
  },
  [NodifiEnumKindsIncome.OtherIncome]: {
    rows: [IncomeRows.AdditionalNotes],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.Time,
      IncomeDetails.NetIncome,
      IncomeDetails.IncomePeriod,
      IncomeDetails.AdditionalNotes,
    ],
  },
  [NodifiEnumKindsIncome.WorkersCompensation]: {
    rows: [IncomeRows.AdditionalNotes],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.Time,
      IncomeDetails.NetIncome,
      IncomeDetails.IncomePeriod,
      IncomeDetails.AdditionalNotes,
    ],
  },
  [NodifiEnumKindsIncome.SelfEmployed]: {
    rows: [IncomeRows.EmploymentJobStatus, IncomeRows.NatureOfBusiness, IncomeRows.BusinessName],
    details: [
      IncomeDetails.IncomeSituation,
      IncomeDetails.EmploymentJobStatus,
      IncomeDetails.StartDate,
      IncomeDetails.EndDate,
      IncomeDetails.Time,
      IncomeDetails.BusinessName,
      IncomeDetails.Abn,
      IncomeDetails.NatureOfBusiness,
      IncomeDetails.SelfEmployedGstRegistered,
      IncomeDetails.SelfEmployedDateRegisteredGst,
      IncomeDetails.IncomeAddress,
      IncomeDetails.GrossAnnualIncome,
      IncomeDetails.NetMonthlyAmount,
    ],
  },
};
