import { z } from 'zod';

export const cpddPreferenceSchema = z.object({
  recommendationReason: z.string(),
  meetsTargetMarketDetermination: z.boolean().nullable(),
  whyCustomerDoesNotMeetTargetMarket: z.string().optional(),
});

export type CpddPreferenceSchemaType = z.infer<typeof cpddPreferenceSchema>;
