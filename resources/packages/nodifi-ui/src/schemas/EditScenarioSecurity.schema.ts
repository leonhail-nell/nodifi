import { z } from 'zod';

export const commercialScenarioSecuritySchema = z.object({
  description: z.string().min(1, { error: 'Description is required' }),
  owners: z.array(z.string()).min(1, { error: 'At least one owner must be provided.' }),
  comments: z.string(),
});

export type EditScenarioSecuritySchemaType = z.infer<typeof commercialScenarioSecuritySchema>;
