/**
 * @remarks
 * The maximum number of individuals that can be selected in the Bank Statement drawer.
 */
export const MAX_SELECTED_INDIVIDUALS = 2;

export const BankStatementToggleOptions = {
  current: 'Current',
  bankStatement: 'Bank Statement',
  custom: 'Custom',
} as const;

export const BankStatementLogos = {
  illion: `${import.meta.env.VITE_S3_URL}/assets/img/illion.png`,
} as const;
