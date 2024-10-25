import z from 'zod';

export const editCpdDocumentSchema = z.object({
  recommendationReason: z.string(),
});

export type EditCpdDocumentSchemaType = z.infer<typeof editCpdDocumentSchema>;
