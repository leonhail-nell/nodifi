import { z } from 'zod';

export const cpddPreferenceSchema = z.object({
  meetsTargetMarketDetermination: z.boolean().nullable().optional(),
  whyCustomerDoesNotMeetTargetMarket: z.string().optional(),
});

export type CpddPreferenceSchemaType = z.infer<typeof cpddPreferenceSchema>;
