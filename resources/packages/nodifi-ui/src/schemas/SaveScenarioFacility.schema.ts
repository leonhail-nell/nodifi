import {
  EnumsCommercialLendingFacilityType,
  EnumsCommercialLendingProduct,
  EnumsCommercialLendingRepaymentType,
} from '@/types/enums';
import z from 'zod';

export const saveScenarioFacilitySchema = z.object({
  type: z.nativeEnum(EnumsCommercialLendingFacilityType),
  additionalFunds: z.string().optional(),
  useOfFunds: z.string().optional(),
  securities: z.array(z.number().int()),
  existing: z.object({
    amountFinanced: z.string().optional(),
    product: z.nativeEnum(EnumsCommercialLendingProduct).optional(),
    lender: z.string().optional(),
    term: z.number().int().optional(),
    repaymentType: z.nativeEnum(EnumsCommercialLendingRepaymentType).optional(),
    interestRate: z.string().optional(),
    interestRateBuffer: z.string().optional(),
    loanReference: z.string().optional(),
    hasManualRepaymentsCalculation: z.boolean(),
    manualMonthlyRepayment: z.string().optional(),
    manualAnnualRepayment: z.string().optional(),
    manualBufferedMonthlyRepayment: z.string().optional(),
    manualBufferedAnnualRepayment: z.string().optional(),
  }),
  proposed: z.object({
    amountFinanced: z.string().optional(),
    product: z.nativeEnum(EnumsCommercialLendingProduct).optional(),
    lender: z.string().optional(),
    term: z.number().int().optional(),
    repaymentType: z.nativeEnum(EnumsCommercialLendingRepaymentType).optional(),
    interestRate: z.string().optional(),
    interestRateBuffer: z.string().optional(),
    hasManualRepaymentsCalculation: z.boolean(),
    manualMonthlyRepayment: z.string().optional(),
    manualAnnualRepayment: z.string().optional(),
    manualBufferedMonthlyRepayment: z.string().optional(),
    manualBufferedAnnualRepayment: z.string().optional(),
  }),
});

export type SaveScenarioFacilitySchemaType = z.infer<typeof saveScenarioFacilitySchema>;
