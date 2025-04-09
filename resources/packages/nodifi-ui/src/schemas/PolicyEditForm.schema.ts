import { z } from 'zod';

export const policyEditFormSchema = z.object({
  type: z.string(),
  description: z.string(),
  provider: z.string().nullable(),
  isFinanced: z.boolean().or(z.undefined()),
  premium: z.string(),
});

export type PolicyEditFormSchemaType = z.infer<typeof policyEditFormSchema>;
