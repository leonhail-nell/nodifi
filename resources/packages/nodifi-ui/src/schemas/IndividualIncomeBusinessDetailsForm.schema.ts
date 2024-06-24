import z from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const individualIncomeBusinessDetailsFormSchema = z.object({
  individualIncomeBusinessDetails: z.object({
    businessName: z.string(),
    natureOfBusiness: z.string(),
    abn: z.string(),
    gstRegistered: z.boolean().nullable(),
    gstDateRegistered: z.string().date().nullable(),
    address: addressFieldFormSchema,
  }),
});

export type IndividualIncomeBusinessDetailsFormSchemaType = z.infer<typeof individualIncomeBusinessDetailsFormSchema>;
