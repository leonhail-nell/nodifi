import { z } from 'zod';

export const setPeopleSchema = z.object({
  primaryPerson: z.string().nullable().optional(),
  secondaryPerson: z.string().nullable().optional(),
  secondaryPersonRole: z.string().nullable().optional(),
});

export type SetPeopleSchemaType = z.infer<typeof setPeopleSchema>;
