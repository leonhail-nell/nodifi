import { z } from 'zod';
export const setPeopleSchema = z.object({
  primaryPerson: z.string(),
  secondaryPerson: z.string().optional(),
  secondaryPersonRole: z.string().optional(),
});

export type SetPeopleSchemaType = z.infer<typeof setPeopleSchema>;
