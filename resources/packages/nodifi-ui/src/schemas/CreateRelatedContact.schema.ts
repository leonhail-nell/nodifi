import { z } from 'zod';

export const createRelatedContactSchema = z.object({
  individualId: z.string().optional(),
  organisationId: z.string().optional(),
  dealRoles: z.array(z.string()),
});

export type CreateRelatedContactSchemaType = z.infer<typeof createRelatedContactSchema>;
