import { z } from 'zod';

export const bidSecondaryPreferenceSchema = z.object({
  recommendationReason: z.string().optional(),
});

export type BidSecondaryPreferenceSchemaType = z.infer<typeof bidSecondaryPreferenceSchema>;
