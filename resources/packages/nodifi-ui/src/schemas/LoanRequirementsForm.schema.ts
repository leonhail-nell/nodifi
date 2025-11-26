import { t } from '@nodifi/i18n';
import { EnumsFinancialMethod, NodifiEnumValuesPaymentTerm } from '@nodifi/types';
import { removeNonNumeric } from '@nodifi/utils';
import z from 'zod';

export const loanRequirementsFormSchema = z.object({
  purchasePrice: z.string().refine((val) => Number.parseFloat(removeNonNumeric(val)) > 0, {
    error: t('number.greaterThanZero', { ns: 'fields', field: 'Purchase Price' }),
  }),
  cashDeposit: z.string(),
  tradeInValue: z.string(),
  payoutAmount: z.string(),
  requiredLoanAmount: z.string().refine((val) => Number.parseFloat(removeNonNumeric(val)) > 0, {
    error: t('number.greaterThanZero', { ns: 'fields', field: 'Required Loan Amount' }),
  }),
  balloon: z.object({
    amount: z.string(),
    method: z.enum([EnumsFinancialMethod.Dollar, EnumsFinancialMethod.Percentage], {
      error: 'Balloon Method required',
    }),
    percentage: z.string(),
  }),
  preferredLoanTerm: z.enum(['12', '24', '36', '48', '60', '72', '84'], {
    error: 'Preferred Loan Term required',
  }),
});

export const loanRequirementsCommercialFormSchema = loanRequirementsFormSchema.extend({
  paymentTerms: z.nativeEnum(NodifiEnumValuesPaymentTerm, {
    error: 'Payment Terms required',
  }),
});

export type LoanRequirementsFormSchemaType = z.infer<typeof loanRequirementsFormSchema>;

export type LoanRequirementsCommercialFormSchemaType = z.infer<typeof loanRequirementsCommercialFormSchema>;
