import { NodifiEnumValuesApplicationType, type TypeOfNodifiEnumValuesApplicationType } from '@nodifi/types';
import { type RouterGlobal } from 'momentum-trail';

export const ApplicationActions = {
  Status: 'Status',
  Invite: 'Invite',
  Edit: 'Edit',
  More: 'More',
  SubmitToHub: 'SubmitToHub',
  SubmitToLender: 'SubmitToLender',
  SendPrivacy: 'SendPrivacy',
  PrintApplication: 'PrintApplication',
} as const;

export const ApplicationPages = {
  Status: 'Change Status',
  MyApp: 'MyAPP',
  View: 'View',
  Edit: 'Edit Application',
  Invite: 'Send Fact Find',
  SubmitToHub: 'Submit to Hub',
  SubmitToLender: 'Submit to Lender',
  Roles: 'Roles',
  People: 'People',
  AssetsLiabilities: 'Assets+Liabilities',
  GeneralExpenses: 'General Expenses',
  Purchases: 'Security',
  References: 'References',
  Servicing: 'Servicing',
  LoanDetails: 'Loan Details',
  EditLoanDetails: 'Edit Loan Details',
  LoanCalculator: 'Loan Calculator',
  Documents: 'Documents',
  SendPrivacy: 'Send Privacy Policy and CG&Q',
  SendPrivacyCommercial: 'Send Privacy Policy',
  PrintApplication: 'Print Application',
} as const;

export const ApplicationInertia: Record<keyof typeof ApplicationPages, keyof RouterGlobal['routes']> = {
  MyApp: 'inertia.applications.show',
  View: 'inertia.applications.show',
  Invite: 'inertia.applications.invite',
  Edit: 'inertia.applications.edit',
  SubmitToHub: 'inertia.applications.submit',
  SubmitToLender: 'inertia.applications.lender',
  Roles: 'inertia.applications.roles',
  People: 'inertia.applications.people',
  AssetsLiabilities: 'inertia.applications.assets',
  GeneralExpenses: 'inertia.applications.expenses',
  Purchases: 'inertia.applications.purchases',
  References: 'inertia.applications.references',
  Servicing: 'inertia.applications.services',
  LoanDetails: 'inertia.applications.v2.show',
  Status: 'inertia.applications.statusstage',
  EditLoanDetails: 'inertia.applications.loanspecificdetails',
  LoanCalculator: 'inertia.applications.loan-calculator',
  Documents: 'inertia.applications.documents',
  SendPrivacy: 'api.v2.people.privacy-disclosures.store',
  SendPrivacyCommercial: 'api.v2.people.privacy-disclosures.store',
  PrintApplication: 'api.v2.run-service',
};

export const EnablementIndividualApplicationType: TypeOfNodifiEnumValuesApplicationType[] = [
  NodifiEnumValuesApplicationType.ConsumerIndividual,
  NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse,
  NodifiEnumValuesApplicationType.ConsumerJoint,
  NodifiEnumValuesApplicationType.CommercialSoleTrader,
  NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee,
];

export * from './asset';
export * from './documents';
export * from './expense';
export * from './income';
export * from './loan';
export * from './people';
export * from './purchase';
export * from './roles';
export * from './service';
