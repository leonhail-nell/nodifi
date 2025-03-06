import {
  EnumsApplicationsProductType,
  NodifiEnumValuesFrequency,
  NodifiEnumValuesPaymentTerm,
  NodifiEnumValuesPersonalLoanReason,
  NodifiEnumValuesSaleType,
} from '@/types/enums';
import { dateInUtc } from '@/utils';
import { z } from 'zod';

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
  lender: z.string().nullable(),
  otherLenderName: z.string(),
  loanReference: z.string(),
  loanTerm: z.string().nullable(),
  balloon: z.string(),
  loanRate: z.string(),
  baseRate: z.string(),
  brokerage: z.string(),
  paymentFrequency: z.nativeEnum(NodifiEnumValuesFrequency).nullable(),
  paymentTerms: z.nativeEnum(NodifiEnumValuesPaymentTerm).nullable(),
  monthlyAccountFees: z.string(),
  monthlyRepayment: z.string(),
  lenderNotes: z.string(),
  feeRequirements: feeRequirementsSchema,
});

export type EditLoanSpecificDetailsSchemaType = z.infer<typeof editLoanSpecificDetailsSchema>;
