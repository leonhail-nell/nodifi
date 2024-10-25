import { z } from 'zod';

export const quoteCustomisationFormSchema = z.object({
  originationFee: z.string(),
  customerRateReduction: z.string(),
});

export const quoteCustomisationCommercialFormSchema = z.object({
  originationFee: z.string(),
  brokerageMethod: z.union([z.literal('$'), z.literal('%'), z.literal('preferredRate')], {
    required_error: 'Brokerage Method required',
  }),
  brokerageAmount: z.string(),
  preferredRate: z.string(),
});

export type QuoteCustomisationFormSchemaType = z.infer<typeof quoteCustomisationFormSchema>;

export type QuoteCustomisationCommercialFormSchemaType = z.infer<typeof quoteCustomisationCommercialFormSchema>;
