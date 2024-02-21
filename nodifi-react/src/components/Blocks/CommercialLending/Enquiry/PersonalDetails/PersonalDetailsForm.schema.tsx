import z from 'zod';
import { addressFieldFormSchema } from '../../../../Forms/AddressField/AddressField.schema';

export const personalDetailsFormSchema = z.object({
  firstName: z.string(),
  middleName: z.string(),
  lastName: z.string(),
  contactNumber: z.string(),
  email: z.string(),
  role: z.string(),
  address: addressFieldFormSchema,
});

export type PersonalDetailsSchemaType = z.infer<typeof personalDetailsFormSchema>;
