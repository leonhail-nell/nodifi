import { z } from 'zod';

export const integrationSettingSchema = z.object({
  credentials: z.record(z.string(), z.string().min(1, { error: 'Required' })),
});

export type IntegrationSettingSchemaType = z.infer<typeof integrationSettingSchema>;
