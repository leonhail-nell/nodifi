import { removeNonNumeric } from '@nodifi/utils';
import z from 'zod';

export const initialPreferencesFormSchema = z.object({
  preferredLoanAmount: z.string().transform(removeNonNumeric),
  preferredBalloon: z.string().transform(removeNonNumeric),
  personalLoanReason: z.string().nullable(),
  preferredTerm: z.string().nullable(),
  preferredSettlement: z.string().nullable(),
  preferredPayment: z.string().transform(removeNonNumeric),
  preferredFrequency: z.string().nullable(),
  additionalPayments: z.boolean().nullable(),
  preferredLender: z.string().max(255),
  lenderReason: z.string(),
});

export type InitialPreferencesSchemaType = z.infer<typeof initialPreferencesFormSchema>;
