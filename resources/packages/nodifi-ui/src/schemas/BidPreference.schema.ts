import { z } from 'zod';

export const bidPreferenceSchema = z.object({
  cost: z.string().optional(),
  customerStatedPriorities: z.string().optional(),
  customerStatedNeedsAndObjectives: z.string().optional(),
  customerPersonalCircumstances: z.string().optional(),
  otherRationaleOrComments: z.string().optional(),
  meetsTargetMarketDetermination: z.boolean().nullable().optional(),
  whyCustomerDoesNotMeetTargetMarket: z.string().optional(),
});

export type BidPreferenceSchemaType = z.infer<typeof bidPreferenceSchema>;
