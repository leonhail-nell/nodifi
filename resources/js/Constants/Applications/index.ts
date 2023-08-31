export const ApplicationPages = {
  People: 'People',
  AssetsLiabilities: 'Assets+Liabilities',
  GeneralExpenses: 'General Expenses',
  Purchases: 'Purchases',
  References: 'References',
  Servicing: 'Servicing',
  LoanDetails: 'Loan Details',
} as const;

export * from './asset';
export * from './expense';
export * from './income';
export * from './loan';
export * from './people';
export * from './purchase';
export * from './service';
