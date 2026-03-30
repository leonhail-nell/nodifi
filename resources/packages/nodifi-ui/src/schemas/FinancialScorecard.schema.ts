import {
  CalculatorsEnumsAggregationMethod,
  CalculatorsEnumsCalculatorType,
  CalculatorsFinancialScorecardsEnumsDataType,
  CalculatorsFinancialScorecardsEnumsPeriodType,
} from '@nodifi/types';
import { removeNonNumeric } from '@nodifi/utils';
import { z } from 'zod';
import { partySchema } from './Party.schema';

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

export const balanceSheetComment = z
  .object({
    days: z.string().nullable(),
    comments: z.string().nullable(),
  })
  .optional();

export const annualisationCommentary = z
  .object({
    variations: z
      .object({
        price: z.string().nullable(),
        cogs: z.string().nullable(),
        overheads: z.string().nullable(),
        sales: z.string().nullable(),
      })
      .optional(),
    balanceSheet: z
      .object({
        creditorTermsOfTrade: balanceSheetComment,
        debitorTermsOfTrade: balanceSheetComment,
        inventoryTurnover: balanceSheetComment,
      })
      .optional(),
  })
  .optional();

export const periodFormSchema = z.object({
  grossProfit: z.string(),
  grossMargin: z.number(),
  netProfitAfterTax: z.string(),
  ebitda: z.string(),
  numberOfDays: z.number(),
  operatingExpenses: z.string().transform(removeNonNumeric),
  cashRatio: cashRatioSchema,
  year: z.string(),
  dataType: z.nativeEnum(CalculatorsFinancialScorecardsEnumsDataType),
  numberOfMonths: z.string(),
  operatingRevenue: z.string().transform((val) => removeNonNumeric(val) || '0'),
  costOfGoodsSold: z.string().transform((val) => removeNonNumeric(val) || '0'),
  taxPaid: z.string().transform((val) => removeNonNumeric(val) || '0'),
  netProfitBeforeTax: z.string().transform((val) => removeNonNumeric(val) || '0'),
  interestPaid: z.string().transform((val) => removeNonNumeric(val) || '0'),
  depreciationAmount: z.string().transform((val) => removeNonNumeric(val) || '0'),
  amortisationAmount: z.string().transform((val) => removeNonNumeric(val) || '0'),
  totalIncomeExpenseAdjustments: z.string().transform((val) => removeNonNumeric(val) || '0'),
  incomeExpenseAdjustments: z.array(
    z.object({
      id: z.string(),
      description: z.string(),
      amount: z.string(),
    })
  ),
  ownersSalaryAdjustments: z.string().transform((val) => removeNonNumeric(val) || '0'),
  dividends: z.string().transform((val) => removeNonNumeric(val) || '0'),
  balanceSheet: balanceSheetSchema,
  lending: lendingSchema,
  annualisationCommentary: annualisationCommentary,
  annualised: z
    .object({
      grossProfit: z.string(),
      grossMargin: z.number(),
      netProfitAfterTax: z.string(),
      ebitda: z.string(),
      numberOfDays: z.number(),
      operatingExpenses: z.string().transform(removeNonNumeric),
      cashRatio: cashRatioSchema,
      year: z.string(),
      dataType: z.nativeEnum(CalculatorsFinancialScorecardsEnumsDataType),
      numberOfMonths: z.string(),
      operatingRevenue: z.string().transform((val) => removeNonNumeric(val) || '0'),
      costOfGoodsSold: z.string().transform((val) => removeNonNumeric(val) || '0'),
      taxPaid: z.string().transform((val) => removeNonNumeric(val) || '0'),
      netProfitBeforeTax: z.string().transform((val) => removeNonNumeric(val) || '0'),
      interestPaid: z.string().transform((val) => removeNonNumeric(val) || '0'),
      depreciationAmount: z.string().transform((val) => removeNonNumeric(val) || '0'),
      amortisationAmount: z.string().transform((val) => removeNonNumeric(val) || '0'),
      totalIncomeExpenseAdjustments: z.string().transform((val) => removeNonNumeric(val) || '0'),
      incomeExpenseAdjustments: z.array(
        z.object({
          id: z.string(),
          description: z.string(),
          amount: z.string(),
        })
      ),
      ownersSalaryAdjustments: z.string().transform((val) => removeNonNumeric(val) || '0'),
      dividends: z.string().transform((val) => removeNonNumeric(val) || '0'),
      balanceSheet: balanceSheetSchema,
      lending: lendingSchema,
    })
    .optional(),
});

const collectedPeriods = z.record(z.string(), periodFormSchema).optional();

export const financialScorecardFormSchema = z.object({
  selectedBusiness: partySchema?.optional(),
  businessId: z.string(),
  businessName: z.string(),
  numberOfPeriods: z.string(),
  periodType: z.nativeEnum(CalculatorsFinancialScorecardsEnumsPeriodType),
  periods: z.array(periodFormSchema),
  collectedPeriods: collectedPeriods,
  collectedIncomeExpenseAdjustments: z.array(
    z.object({
      id: z.string(),
      description: z.string(),
      periods: z.array(
        z.object({
          year: z.string(),
          amount: z.string(),
        })
      ),
    })
  ),
  description: z.string().optional().nullable(),
  toYear: z.string(),
});

export const financialScorecardCalculatorSchema = z.object({
  type: z.literal(CalculatorsEnumsCalculatorType.FinancialScorecard),
  parties: z.array(partySchema),
  input: financialScorecardFormSchema.optional().nullable(),
  aggregationMethod: z
    .enum([CalculatorsEnumsAggregationMethod.Automatic, CalculatorsEnumsAggregationMethod.Manual])
    .nullable(),
});

export type FinancialScorecardCalculatorSchemaType = z.infer<typeof financialScorecardCalculatorSchema>;
export type CollectedPeriodsType = z.infer<typeof collectedPeriods>;
export type FinancialScorecardFormSchemaType = z.infer<typeof financialScorecardFormSchema>;
export type PeriodFormSchemaType = z.infer<typeof periodFormSchema>;
