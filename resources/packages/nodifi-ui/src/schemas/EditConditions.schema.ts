import z from 'zod';

export const editConditionsSchema = z.object({
  approval: z.string().min(1, { error: 'Approval is required.' }),
  settlement: z.string().min(1, { error: 'Settlement is required.' }),
});

export type EditConditionsSchemaType = z.infer<typeof editConditionsSchema>;
