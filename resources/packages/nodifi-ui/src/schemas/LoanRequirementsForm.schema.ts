import { EnumsFinancialMethod, NodifiEnumValuesPaymentTerm } from '@nodifi/types';
import z from 'zod';

export const loanRequirementsFormSchema = z.object({
  purchasePrice: z
    .string({ invalid_type_error: 'Invalid value', required_error: 'Purchase Price required' })
    .min(1, 'Purchase Price required'),
  cashDeposit: z.string(),
  tradeInValue: z.string(),
  payoutAmount: z.string(),
  requiredLoanAmount: z
    .string({
      invalid_type_error: 'Invalid value',
      required_error: 'Required Loan Amount required',
    })
    .min(1),
  balloon: z.object({
    amount: z.string(),
    method: z.enum([EnumsFinancialMethod.Dollar, EnumsFinancialMethod.Percentage], {
      invalid_type_error: 'Invalid value',
      required_error: 'Balloon Method required',
    }),
    percentage: z.string(),
  }),
  preferredLoanTerm: z.enum(['12', '24', '36', '48', '60', '72', '84'], {
    invalid_type_error: 'Invalid value',
    required_error: 'Preferred Loan Term required',
  }),
});

export const loanRequirementsCommercialFormSchema = loanRequirementsFormSchema.merge(
  z.object({
    paymentTerms: z.nativeEnum(NodifiEnumValuesPaymentTerm, {
      invalid_type_error: 'Invalid value',
      required_error: 'Payment Terms required',
    }),
  })
);

export type LoanRequirementsFormSchemaType = z.infer<typeof loanRequirementsFormSchema>;

export type LoanRequirementsCommercialFormSchemaType = z.infer<typeof loanRequirementsCommercialFormSchema>;
