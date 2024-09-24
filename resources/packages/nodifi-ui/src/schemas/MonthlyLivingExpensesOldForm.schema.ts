import { z } from 'zod';

export const monthlyLivingExpensesOldFormSchema = z.object({
  foodAndClothing: z.string(),
  transport: z.string(),
  utilitiesAndRates: z.string(),
  lifestyle: z.string(),
  tvAndCommunication: z.string(),
  childCareFees: z.string(),
  familyMaintenance: z.string(),
  insurance: z.string(),
  education: z.string(),
  otherLivingExpenses: z.string(),
});

export type MonthlyLivingExpensesOldFormSchemaType = z.infer<typeof monthlyLivingExpensesOldFormSchema>;
