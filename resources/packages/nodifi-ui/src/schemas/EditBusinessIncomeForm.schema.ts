import { z } from 'zod';

export const editBusinessIncomeFormSchema = z.object({
  incomeVerificationMethod: z.string().nullable(),
  reportingPeriod: z.string().nullable(),
  revenue: z.string(),
  depreciation: z.string(),
  profitBeforeTaxAnnual: z.string(),
});

export type EditBusinessIncomeFormSchemaType = z.infer<typeof editBusinessIncomeFormSchema>;
