import z from 'zod';
import { personalDetailsFormSchema } from './PersonalDetailsForm.schema';

export const primaryIndividualFormSchema = z.object({
  personalDetails: personalDetailsFormSchema,
});

export type PrimaryIndividualFormSchemaType = z.infer<typeof primaryIndividualFormSchema>;
