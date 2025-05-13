import { z } from 'zod';

const acknowledgementSchema = z.object({
  id: z.string(),
  content: z.string(),
  slug: z.string(),
  checked: z.boolean(),
});

export const submissionAcknowledgementSchema = z.object({
  acknowledgements: z.array(acknowledgementSchema),
});

export type SubmissionAcknowledgementSchemaType = z.infer<typeof submissionAcknowledgementSchema>;
