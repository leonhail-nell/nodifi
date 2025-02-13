import { z } from 'zod';

export const incomeExpenseAdjustmentSchema = z.object({
  incomeAdjustments: z.array(
    z.object({
      id: z.string(),
      description: z.string(),
      periods: z.array(
        z.object({
          year: z.string(),
          amount: z.string(),
        })
      ),
    })
  ),
});

export type IncomeExpenseAdjustmentSchemaType = z.infer<typeof incomeExpenseAdjustmentSchema>;
