import { BankStatementsEnumsStatementPeriod, TypeOfBankStatementsEnumsStatementPeriod } from '@nodifi/types';
import { BankStatementRequestRowSchemaType } from '../schemas';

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
  illion: `${import.meta.env.VITE_S3_URL}/img/illion.png`,
} as const;

export const BankStatementPeriodOptions: { label: string; value: TypeOfBankStatementsEnumsStatementPeriod }[] = [
  { label: '90 Days', value: BankStatementsEnumsStatementPeriod.NinetyDays },
  { label: '180 Days', value: BankStatementsEnumsStatementPeriod.OneHundredAndEightyDays },
  { label: '365 Days', value: BankStatementsEnumsStatementPeriod.ThreeHundredAndSixtyFiveDays },
] as const;

export const BankStatementPeriodValues: Record<90 | 180 | 365, TypeOfBankStatementsEnumsStatementPeriod> = {
  90: BankStatementsEnumsStatementPeriod.NinetyDays,
  180: BankStatementsEnumsStatementPeriod.OneHundredAndEightyDays,
  365: BankStatementsEnumsStatementPeriod.ThreeHundredAndSixtyFiveDays,
} as const;

export const defaultBankStatementRowRequest: BankStatementRequestRowSchemaType = {
  id: '',
  statementPeriod: BankStatementsEnumsStatementPeriod.NinetyDays,
  subjects: [],
};
