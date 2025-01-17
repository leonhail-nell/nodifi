import z from 'zod';

export const editConsolidatedGroupNameSchema = z.object({
  name: z.string().min(1, { message: 'Name is required.' }),
});

export type EditConsolidatedGroupNameSchemaType = z.infer<typeof editConsolidatedGroupNameSchema>;
