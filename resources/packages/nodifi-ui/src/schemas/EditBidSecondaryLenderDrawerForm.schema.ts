import { NodifiEnumValuesPaymentTerm } from '@nodifi/types';
import { z } from 'zod';

export const editBidSecondaryLenderFormSchema = z.object({
  requiredLoanAmount: z.string(),
  lender: z.string().nullable(),
  loanTerm: z.string().nullable(),
  balloon: z.string(),
  customerRate: z.string(),
  baseRate: z.string(),
  brokerage: z.string(),
  paymentTerms: z.nativeEnum(NodifiEnumValuesPaymentTerm).nullable(),
  monthlyAccountFees: z.string(),
  monthlyRepayment: z.string(),
  originationFee: z.string(),
  establishmentFee: z.string(),
  riskFee: z.string(),
  ppsrFee: z.string(),
});

export type EditBidSecondaryLenderFormSchemaType = z.infer<typeof editBidSecondaryLenderFormSchema>;
