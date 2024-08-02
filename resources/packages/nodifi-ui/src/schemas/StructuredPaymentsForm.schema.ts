import { z } from 'zod';

const periodSchema = z.object(
  {
    period: z.number(),
    formattedDate: z.string(),
  },
  { message: 'To and From periods are required' }
);

export const structuredPaymentsFormSchema = z
  .object({
    from: periodSchema,
    to: periodSchema,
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
