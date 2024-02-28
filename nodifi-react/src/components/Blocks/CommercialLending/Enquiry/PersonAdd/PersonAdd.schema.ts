import z from 'zod';
import { personalDetailsSchema } from '../PersonalDetails/PersonalDetails.schema';

export const personAddSchema = z.object({
  selectExisting: z.boolean(),
  role: z.string(),
  personalDetails: personalDetailsSchema,
});

export type PersonAddSchemaType = z.infer<typeof personAddSchema>;
