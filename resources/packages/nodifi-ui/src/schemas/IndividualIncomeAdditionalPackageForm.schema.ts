import { z } from 'zod';
import { removeNonNumeric } from '../utils';

export const individualIncomeAdditionalPackageFormSchema = z.object({
  individualIncomeAdditionalPackage: z.object({
    overtimePay: z.string().transform(removeNonNumeric),
    bonus: z.string().transform(removeNonNumeric),
    commission: z.string().transform(removeNonNumeric),
    workAllowance: z.string().transform(removeNonNumeric),
  }),
});

export type IndividualIncomeAdditionalPackageFormSchemaType = z.infer<
  typeof individualIncomeAdditionalPackageFormSchema
>;
