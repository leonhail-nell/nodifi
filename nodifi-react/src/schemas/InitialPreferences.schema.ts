import z from 'zod';

export const initialPreferencesFormSchema = z.object({
  preferredLoanAmount: z.string(),
  preferredBalloon: z.string(),
  personalLoanReason: z.string(),
  preferredTerm: z.string(),
  preferredSettlement: z.string(),
  preferredPayment: z.string(),
  preferredFrequency: z.string(),
  additionalPayments: z.boolean().or(z.undefined()),
  preferredLender: z.string(),
  lenderReason: z.string(),
});

export type InitialPreferencesSchemaType = z.infer<typeof initialPreferencesFormSchema>;
