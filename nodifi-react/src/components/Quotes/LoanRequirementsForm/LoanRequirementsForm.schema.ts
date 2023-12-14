import { NodifiEnumValuesPaymentTerm } from '@/types/enums';
import z from 'zod';

export const loanRequirementsFormSchema = z.object({
  purchasePrice: z
    .string({ invalid_type_error: 'Invalid value', required_error: 'Purchase Price required' })
    .min(1, 'Purchase Price required'),
  cashDeposit: z
    .string({
      invalid_type_error: 'Invalid value',
      required_error: 'Cash Deposit required',
    })
    .min(1, 'Cash Deposit required'),
  tradeInValue: z
    .string({
      invalid_type_error: 'Invalid value',
      required_error: 'Trade In Value required',
    })
    .min(1, 'Trade In Value required'),
  payoutAmount: z
    .string({
      invalid_type_error: 'Invalid value',
      required_error: 'Payout Amount required',
    })
    .min(1, 'Payout Amount required'),
  requiredLoanAmount: z
    .string({
      invalid_type_error: 'Invalid value',
      required_error: 'Required Loan Amount required',
    })
    .min(1),
  balloonMethod: z.enum(['$', '%'], {
    invalid_type_error: 'Invalid value',
    required_error: 'Balloon Method required',
  }),
  balloon: z
    .string({
      invalid_type_error: 'Invalid value',
      required_error: 'Balloon required',
    })
    .min(1, 'Balloon required'),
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
