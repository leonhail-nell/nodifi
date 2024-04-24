import { partySchema } from '@/schemas';
import {
  CalculatorsFinancialScorecardEnumsDataType,
  CalculatorsFinancialScorecardEnumsPeriodType,
} from '@/types/enums';
import { removeNonNumeric } from '@/utils';
import { z } from 'zod';

export const cashRatioSchema = z.object({
  workingCapitalDays: z.number(),
  receivableDays: z.number(),
  inventoryDays: z.number(),
  payablesDays: z.number(),
});

export const balanceSheetSchema = z.object({
  numberOfMonths: z.string(),
  cash: z.string().transform((val) => removeNonNumeric(val) || '0'),
  accountsReceivable: z.string().transform((val) => removeNonNumeric(val) || '0'),
  inventory: z.string().transform((val) => removeNonNumeric(val) || '0'),
  fixedAssets: z.string().transform((val) => removeNonNumeric(val) || '0'),
  totalAssets: z.string().transform((val) => removeNonNumeric(val) || '0'),
  totalCurrentAssets: z.string().transform((val) => removeNonNumeric(val) || '0'),
  accountsPayable: z.string().transform((val) => removeNonNumeric(val) || '0'),
  totalLiabilities: z.string().transform((val) => removeNonNumeric(val) || '0'),
  totalCurrentLiabilities: z.string().transform((val) => removeNonNumeric(val) || '0'),
});

export const lendingSchema = z.object({
  totalExistingLending: z.string().transform((val) => removeNonNumeric(val) || '0'),
  currentLoans: z.string().transform((val) => removeNonNumeric(val) || '0'),
  nonCurrentLoans: z.string().transform((val) => removeNonNumeric(val) || '0'),
});

export const commentsSchema = z.object({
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
});

export const balanceSheetComment = z
  .object({
    days: z.string(),
    comments: z.string(),
  })
  .nullable();

export const annualisationCommentary = z
  .object({
    variations: z
      .object({
        price: z.string(),
        cogs: z.string(),
        overheads: z.string(),
        sales: z.string(),
      })
      .nullable(),
    balanceSheet: z
      .object({
        creditorTermsOfTrade: balanceSheetComment,
        debitorTermsOfTrade: balanceSheetComment,
        inventoryTurnover: balanceSheetComment,
      })
      .nullable(),
  })
  .nullable();

export const periodFormSchema = z.object({
  grossMargin: z.string(),
  netProfitAfterTax: z.string(),
  ebitdao: z.string(),
  numberOfDays: z.number(),
  operatingExpenses: z.string().transform(removeNonNumeric),
  cashRatio: cashRatioSchema,
  year: z.string(),
  dataType: z.nativeEnum(CalculatorsFinancialScorecardEnumsDataType),
  numberOfMonths: z.string(),
  operatingRevenue: z.string().transform((val) => removeNonNumeric(val) || '0'),
  costOfGoodsSold: z.string().transform((val) => removeNonNumeric(val) || '0'),
  taxPaid: z.string().transform((val) => removeNonNumeric(val) || '0'),
  netProfitBeforeTax: z.string().transform((val) => removeNonNumeric(val) || '0'),
  interestPaid: z.string().transform((val) => removeNonNumeric(val) || '0'),
  depreciationAmount: z.string().transform((val) => removeNonNumeric(val) || '0'),
  totalIncomeExpenseAdjustments: z.string().transform((val) => removeNonNumeric(val) || '0'),
  ownersSalaryAdjustments: z.string().transform((val) => removeNonNumeric(val) || '0'),
  dividends: z.string().transform((val) => removeNonNumeric(val) || '0'),
  balanceSheet: balanceSheetSchema,
  lending: lendingSchema,
  annualisationCommentary: annualisationCommentary,
  annualised: z
    .object({
      grossMargin: z.string(),
      netProfitAfterTax: z.string(),
      ebitdao: z.string(),
      numberOfDays: z.number(),
      operatingExpenses: z.string().transform(removeNonNumeric),
      cashRatio: cashRatioSchema,
      year: z.string(),
      dataType: z.nativeEnum(CalculatorsFinancialScorecardEnumsDataType),
      numberOfMonths: z.string(),
      operatingRevenue: z.string().transform((val) => removeNonNumeric(val) || '0'),
      costOfGoodsSold: z.string().transform((val) => removeNonNumeric(val) || '0'),
      taxPaid: z.string().transform((val) => removeNonNumeric(val) || '0'),
      netProfitBeforeTax: z.string().transform((val) => removeNonNumeric(val) || '0'),
      interestPaid: z.string().transform((val) => removeNonNumeric(val) || '0'),
      depreciationAmount: z.string().transform((val) => removeNonNumeric(val) || '0'),
      totalIncomeExpenseAdjustments: z.string().transform((val) => removeNonNumeric(val) || '0'),
      ownersSalaryAdjustments: z.string().transform((val) => removeNonNumeric(val) || '0'),
      dividends: z.string().transform((val) => removeNonNumeric(val) || '0'),
      balanceSheet: balanceSheetSchema,
      lending: lendingSchema,
      annualisationCommentary: annualisationCommentary,
    })
    .optional(),
});

export const financialScorecardFormSchema = z.object({
  selectedBusiness: partySchema.optional(),
  businessId: z.string(),
  businessName: z.string(),
  numberOfPeriods: z.string(),
  periodType: z.nativeEnum(CalculatorsFinancialScorecardEnumsPeriodType),
  periods: z.array(periodFormSchema),
  description: z.string().optional(),
  toYear: z.string(),
});

export type FinancialScorecardFormSchemaType = z.infer<typeof financialScorecardFormSchema>;
export type PeriodFormSchemaType = z.infer<typeof periodFormSchema>;
