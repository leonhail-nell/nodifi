import { type RouterGlobal } from 'momentum-trail';

export const ApplicationActions = {
  Status: 'Status',
  Invite: 'Invite',
  Edit: 'Edit',
  SubmitToHub: 'SubmitToHub',
  SubmitToLender: 'SubmitToLender',
} as const;

export const ApplicationPages = {
  Status: 'Status',
  MyApp: 'MyAPP',
  View: 'View',
  Edit: 'Edit Application',
  Invite: 'Invite',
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
  Notes: 'Notes',
  EditLoanDetails: 'Edit Loan Details',
  Documents: 'Documents',
} as const;

export const ApplicationInertia: Record<keyof typeof ApplicationPages, keyof RouterGlobal['routes']> = {
  MyApp: 'inertia.applications.show',
  View: 'inertia.applications.show',
  Invite: 'inertia.applications.invite',
  Edit: 'inertia.applications.edit',
  SubmitToHub: 'inertia.applications.submit',
  SubmitToLender: 'inertia.applications.submit',
  Roles: 'inertia.applications.roles',
  People: 'inertia.applications.people',
  AssetsLiabilities: 'inertia.applications.assets',
  GeneralExpenses: 'inertia.applications.expenses',
  Purchases: 'inertia.applications.purchases',
  References: 'inertia.applications.references',
  Servicing: 'inertia.applications.services',
  LoanDetails: 'inertia.applications.loan-details',
  Notes: 'inertia.applications.notes',
  Status: 'inertia.applications.statusstage',
  EditLoanDetails: 'inertia.applications.loanspecificdetails',
  Documents: 'inertia.applications.documents',
};

export * from './asset';
export * from './documents';
export * from './expense';
export * from './income';
export * from './loan';
export * from './people';
export * from './purchase';
export * from './roles';
export * from './service';
