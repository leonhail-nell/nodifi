import {
  EnablementEnumsBrokerageMethod,
  EnumsApplicationsProductType,
  NodifiEnumValuesFrequency,
  NodifiEnumValuesPaymentTerm,
  NodifiEnumValuesPersonalLoanReason,
  NodifiEnumValuesSaleType,
} from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import { z } from 'zod';
import { isNonFutureDate } from '../utils';
import { fixedPaymentSchema } from './FixedPayment.schema';

export const feeRequirementsSchema = z.object({
  saleType: z.nativeEnum(NodifiEnumValuesSaleType).nullable(),
  personalLoanReason: z.nativeEnum(NodifiEnumValuesPersonalLoanReason).nullable(),
  originationFee: z.string(),
  originationFeeFinanced: z.boolean(),
  lenderRebate: z.string(),
  establishmentFee: z.string(),
  establishmentFeeFinanced: z.boolean(),
  riskFee: z.string(),
  riskFeeFinanced: z.boolean(),
  ppsrFee: z.string(),
  ppsrFeeFinanced: z.boolean(),
  otherBankFees: z.string(),
  otherBankFeesFinanced: z.boolean(),
  totalFinancedFees: z.string(),
  totalUpfrontFees: z.string(),
});

export const payoutFeesSchema = z.object({
  payoutQuote: z.string(),
  payoutQuoteExpiry: z.date().nullable().transform(dateInUtc),
  actualPayoutAmount: z.string(),
  actualPayoutDate: z.date().nullable().transform(dateInUtc),
});

export const editLoanSpecificDetailsSchema = z.object({
  productType: z.nativeEnum(EnumsApplicationsProductType).nullable(),
  requiredLoanAmount: z.string(),
  totalAmountFinanced: z.string(),
  isGstExempt: z.boolean(),
  gstFreeAmount: z.string(),
  isCarLoan: z.boolean(),
  lctApplies: z.boolean(),
  isFuelEfficient: z.boolean(),
  lender: z.string().nullable(),
  otherLenderName: z.string(),
  loanReference: z.string(),
  balloon: fixedPaymentSchema,
  loanRate: z.string(),
  baseRate: z.string(),
  brokerage: z.object({
    method: z.nativeEnum(EnablementEnumsBrokerageMethod),
    amountIncGst: z.string(),
    amountExGst: z.string(),
    percentageExGst: z.string(),
  }),
  itcApplies: z.boolean(),
  paymentTerms: z.nativeEnum(NodifiEnumValuesPaymentTerm).nullable(),
  monthlyAccountFees: z.string(),
  regularRepayment: z.string(),
  monthlyRepayment: z.string(),
  isRegularRepaymentAdjusted: z.boolean(),
  isEffectiveRateAdjusted: z.boolean(),
  lenderNotes: z.string(),
  feeRequirements: feeRequirementsSchema,
  paymentFrequency: z.nativeEnum(NodifiEnumValuesFrequency),
  paymentTerm: z.string().refine((val) => Number(val) > 0, {
    message: 'The term must be above zero.',
  }),
  estimatedSettlement: z.date().nullable().transform(dateInUtc),
  settlementDate: z
    .date()
    .refine(isNonFutureDate, { message: 'Settlement Date cannot be in the future' })
    .nullable()
    .transform(dateInUtc),
  maturityDate: z.date().nullable().transform(dateInUtc),
  paymentTermInMonths: z.string(),
  structuredPayments: z.array(
    z.object({
      period: z.number(),
      date: z.date(),
      paymentAmount: z.string(),
      plusRegularPayment: z.boolean(),
    })
  ),
});

export type EditLoanSpecificDetailsSchemaType = z.infer<typeof editLoanSpecificDetailsSchema>;
