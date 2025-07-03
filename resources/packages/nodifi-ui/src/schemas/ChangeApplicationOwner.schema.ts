import { z } from 'zod';

export const changeApplicationOwnerSchema = z.object({
  assignTo: z.string(),
});

export type ChangeApplicationOwnerSchemaType = z.infer<typeof changeApplicationOwnerSchema>;
