import { z } from 'zod';

export const commercialScenarioSecuritySchema = z.object({
  description: z.string().min(1, { message: 'Description is required' }),
  owners: z.array(z.string()).min(1, { message: 'At least one owner must be provided.' }),
  comments: z.string().optional().default(''),
});

export type EditScenarioSecuritySchemaType = z.infer<typeof commercialScenarioSecuritySchema>;
