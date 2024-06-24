import { z } from 'zod';

export const integrationSettingSchema = z.object({
  credentials: z.record(z.string().min(1, { message: 'Required' })),
});

export type IntegrationSettingSchemaType = z.infer<typeof integrationSettingSchema>;
