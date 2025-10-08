import { removeNonNumeric } from '@nodifi/utils';
import { z } from 'zod';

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
