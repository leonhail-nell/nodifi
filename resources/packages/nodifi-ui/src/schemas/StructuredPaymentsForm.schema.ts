import { z } from 'zod';

export const structuredPaymentsFormSchema = z
  .object({
    from: z.object(
      {
        id: z.string(),
        period: z.number(),
        date: z.string(),
      },
      { message: 'To and From periods are required' }
    ),
    to: z.object(
      {
        id: z.string(),
        period: z.number(),
        date: z.string(),
      },
      { message: 'To and From periods are required' }
    ),
    paymentAmount: z.string(),
    plusRegularRepayment: z.boolean(),
  })
  .superRefine(({ from, to }, ctx) => {
    if (from.period > to.period) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'To period must be after from period',
        path: ['from'],
      });
    }
  });

export type StructuredPaymentsFormSchemaType = z.infer<typeof structuredPaymentsFormSchema>;
