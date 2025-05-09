import { z } from 'zod';

export const editLenderSubmissionNotesSchema = z.object({
  lenderNotes: z.string(),
});

export type EditLenderSubmissionNotesDrawerSchemaType = z.infer<typeof editLenderSubmissionNotesSchema>;
