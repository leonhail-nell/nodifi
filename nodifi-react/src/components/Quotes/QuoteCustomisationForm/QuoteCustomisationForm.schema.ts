import { z } from 'zod';

export const quoteCustomisationFormSchema = z
  .object({
    isForBusiness: z.boolean().optional(),
    originationFee: z.string().min(1, { message: 'Origination Fee required' }),
    customerRateReduction: z.string().optional(),
    preferredRate: z.string().optional(),
  })
  .superRefine((value, ctx) => {
    if (!value.isForBusiness && !value.customerRateReduction) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['customerRateReduction'],
        message: 'Customer Rate Reduction required',
      });
      return;
    }

    if (value.isForBusiness && !value.preferredRate) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['preferredRate'],
        message: 'Preferred rate required',
      });
      return;
    }
  });

export type QuoteCustomisationFormSchemaType = z.infer<typeof quoteCustomisationFormSchema>;
