import z from 'zod';

export const editApplicationDescriptionSchema = z.object({
  description: z.string().max(60, { message: 'Description must be 60 characters or less.' }),
});

export type EditApplicationDescriptionSchemaType = z.infer<typeof editApplicationDescriptionSchema>;
