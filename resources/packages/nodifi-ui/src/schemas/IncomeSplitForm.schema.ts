import { z } from 'zod';

export const incomeSplitFormSchema = z.object({
  incomeSplit: z.object({
    splitRentalIncome: z.boolean().nullable(),
    primaryApplicant: z.object({
      amount: z.string(),
      percentage: z.string(),
    }),
    nonBorrowingSpouse: z.object({
      amount: z.string(),
      percentage: z.string(),
    }),
  }),
});

export type IncomeSplitFormSchemaType = z.infer<typeof incomeSplitFormSchema>;
