import { z } from 'zod';

export const incomeSplitFormSchema = z.object({
  incomeSplit: z.object({
    splitRentalIncome: z.boolean().nullable(),
    primaryPerson: z.object({
      percentage: z.string(),
      amount: z.string(),
    }),
  }),
});

export type IncomeSplitFormSchemaType = z.infer<typeof incomeSplitFormSchema>;
