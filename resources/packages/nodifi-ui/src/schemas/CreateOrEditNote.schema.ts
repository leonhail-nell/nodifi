import { z } from 'zod';

export const createOrEditNoteSchema = z.object({
  subject: z.string(),
  content: z.string().min(1, 'Content is required'),
});

export type CreateOrEditNoteSchemaType = z.infer<typeof createOrEditNoteSchema>;
