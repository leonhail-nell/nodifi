import z from 'zod';
import { addressFieldFormSchema } from '../../../../Forms/AddressField/AddressField.schema';

export const personalDetailsSchema = z.object({
  firstName: z.string(),
  middleName: z.string(),
  lastName: z.string(),
  phone: z.string(),
  email: z.string().email().or(z.literal('')),
  address: addressFieldFormSchema,
});

export type PersonalDetailsSchemaType = z.infer<typeof personalDetailsSchema>;
