import z from 'zod';

export const bidDocumentEditorFormSchema = z.object({
  cost: z.string(),
  customerStatedPriorities: z.string(),
  customerStatedNeedsAndObjectives: z.string(),
  customerPersonalCircumstances: z.string(),
  otherRationaleOrComments: z.string(),
  meetsTargetMarketDetermination: z.boolean().nullable(),
  whyCustomerDoesNotMeetTargetMarket: z.string(),
  secondaryLenderReason: z.string(),
});

export type BidDocumentEditorFormSchemaType = z.infer<typeof bidDocumentEditorFormSchema>;
