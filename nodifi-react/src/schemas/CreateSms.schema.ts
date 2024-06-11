import z from 'zod';

export const createSmsSchema = z.object({
  recipient: z.object({
    id: z.string(),
    name: z.string().nullable(),
    mobilePhone: z.string(),
  }),
  message: z.string().min(1),
});

export type CreateSmsSchemaType = z.infer<typeof createSmsSchema>;
