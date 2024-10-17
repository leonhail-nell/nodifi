import z from 'zod';

export const editCpddDocumentSchema = z.object({
  recommendationReason: z.string(),
});

export type EditCpddDocumentSchemaType = z.infer<typeof editCpddDocumentSchema>;
