import { z } from 'zod';

export const bidPreferenceSchema = z.object({
  cost: z.string(),
  customerStatedPriorities: z.string(),
  customerStatedNeedsAndObjectives: z.string(),
  customerPersonalCircumstances: z.string(),
  otherRationaleOrComments: z.string(),
  meetsTargetMarketDetermination: z.boolean().nullable(),
  whyCustomerDoesNotMeetTargetMarket: z.string().optional(),
});

export type BidPreferenceSchemaType = z.infer<typeof bidPreferenceSchema>;
