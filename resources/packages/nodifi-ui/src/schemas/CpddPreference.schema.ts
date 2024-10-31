import { z } from 'zod';

export const cpddPreferenceSchema = z.object({
  recommendationReason: z.string(),
});

export type CpddPreferenceSchemaType = z.infer<typeof cpddPreferenceSchema>;
