import { dateInUtc } from '@/utils';
import z from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const individualIncomeBusinessDetailsFormSchema = z.object({
  individualIncomeBusinessDetails: z.object({
    businessName: z.string(),
    natureOfBusiness: z.string(),
    abn: z.string(),
    gstRegistered: z.boolean().nullable(),
    gstDateRegistered: z.date().nullable().transform(dateInUtc),
    address: addressFieldFormSchema,
  }),
});

export type IndividualIncomeBusinessDetailsFormSchemaType = z.infer<typeof individualIncomeBusinessDetailsFormSchema>;
