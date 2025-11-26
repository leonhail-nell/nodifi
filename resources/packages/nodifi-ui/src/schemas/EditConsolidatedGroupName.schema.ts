import z from 'zod';

export const editConsolidatedGroupNameSchema = z.object({
  name: z.string().min(1, { error: 'Name is required.' }),
});

export type EditConsolidatedGroupNameSchemaType = z.infer<typeof editConsolidatedGroupNameSchema>;
