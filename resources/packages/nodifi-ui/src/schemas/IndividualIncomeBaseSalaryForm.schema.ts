import { z } from 'zod';
import { removeNonNumeric } from '../utils';

export const individualIncomeBaseSalaryFormSchema = z.object({
  individualIncomeBaseSalary: z.object({
    netStandardPay: z.string().transform(removeNonNumeric),
    incomePeriod: z.string().nullable(),
    grossAnnualIncome: z.string().transform(removeNonNumeric),
    netMonthlyAmount: z.string().transform(removeNonNumeric),
  }),
});

export type IndividualIncomeBaseSalaryFormSchemaType = z.infer<typeof individualIncomeBaseSalaryFormSchema>;
