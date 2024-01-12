import { isValidAustralianPhoneNumber } from '@/utils';
import z from 'zod';

export const vendorDetailsSchema = z.object({
  vendorFound: z.boolean().or(z.undefined()),
  name: z.string(),
  phone: z.string().refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' }).or(z.literal('')),
  email: z.string().email().or(z.literal('')),
});

export type VendorDetailsSchemaType = z.infer<typeof vendorDetailsSchema>;
