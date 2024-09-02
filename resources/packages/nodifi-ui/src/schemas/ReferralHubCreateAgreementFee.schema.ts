import { z } from 'zod';
import { referralFeePricingFormSchema } from './ReferralFeePricingForm.schema';

export const referralHubUpdateAgreementSchema = z.object({
  referralFeePricing: referralFeePricingFormSchema,
});

export type ReferralHubUpdateAgreementSchemaType = z.infer<typeof referralHubUpdateAgreementSchema>;
