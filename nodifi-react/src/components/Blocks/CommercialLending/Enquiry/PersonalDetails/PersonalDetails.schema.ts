import z from 'zod';
import { addressFieldFormSchema } from '../../../../Forms/AddressField/AddressField.schema';

export const personalDetailsSchema = z.object({
  id: z.string(),
  firstName: z.string(),
  middleName: z.string(),
  lastName: z.string(),
  contactNumber: z.string(),
  email: z.string().email().or(z.literal('')),
  address: addressFieldFormSchema,
});

export type PersonalDetailsSchemaType = z.infer<typeof personalDetailsSchema>;
