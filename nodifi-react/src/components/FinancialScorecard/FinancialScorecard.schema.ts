import {
  CalculatorsFinancialScorecardEnumsDataType,
  CalculatorsFinancialScorecardEnumsPeriodType,
} from '@/types/enums';
import { removeNonNumeric } from '@/utils';
import { z } from 'zod';

export const periodFormSchema = z.object({
  year: z.string(),
  dataType: z.nativeEnum(CalculatorsFinancialScorecardEnumsDataType),
  numberOfMonths: z.string(),
  operatingRevenue: z.string().transform(removeNonNumeric),
  costOfGoodsSold: z.string().transform(removeNonNumeric),
  taxPaid: z.string(),
  interestPaid: z.string(),
  depreciationAmount: z.string(),
  totalIncomeExpenseAdjustments: z.string(),
  ownersSalaryAdjustments: z.string(),
  dividends: z.string(),
  netProfitBeforeTax: z.string(),
  balanceSheet: z.object({
    numberOfMonths: z.string(),
    cash: z.string(),
    accountsReceivable: z.string(),
    inventory: z.string(),
    fixedAssets: z.string(),
    totalAssets: z.string(),
    totalCurrentAssets: z.string(),
    accountsPayable: z.string(),
    totalCurrentLiabilities: z.string(),
    totalLiabilities: z.string(),
    loansCurrent: z.string(),
    loansNonCurrent: z.string(),
  }),
  comments: z.object({
    price: z.string(),
    cogs: z.string(),
    overheads: z.string(),
    sales: z.string(),
    termsOfTradeCreditors: z.string(),
    termsOfTradeCreditorsDays: z.string(),
    termsOfTradeDebitors: z.string(),
    termsOfTradeDebitorsDays: z.string(),
    inventoryTurnover: z.string(),
    inventoryTurnoverDays: z.string(),
  }),
});

export const financialScorecardFormSchema = z.object({
  description: z.string(),
  periodType: z.nativeEnum(CalculatorsFinancialScorecardEnumsPeriodType),
  numberOfPeriods: z.string(),
  toYear: z.string(),
  periods: z.array(periodFormSchema),
});

export type FinancialScorecardFormSchemaType = z.infer<typeof financialScorecardFormSchema>;
export type PeriodFormSchemaType = z.infer<typeof periodFormSchema>;
