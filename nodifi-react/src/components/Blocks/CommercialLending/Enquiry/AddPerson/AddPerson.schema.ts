import z from 'zod';
import { personalDetailsSchema } from '../PersonalDetails/PersonalDetails.schema';

export const addPersonSchema = z.object({
  selectExisting: z.boolean(),
  role: z.string(),
  personalDetails: personalDetailsSchema,
});

export type AddPersonSchemaType = z.infer<typeof addPersonSchema>;
