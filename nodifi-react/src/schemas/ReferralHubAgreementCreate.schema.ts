import { z } from 'zod';

export const referralHubAgreementSchema = z.object({
  accept: z.boolean(),
});

export type ReferralHubAgreementSchemaType = z.infer<typeof referralHubAgreementSchema>;
