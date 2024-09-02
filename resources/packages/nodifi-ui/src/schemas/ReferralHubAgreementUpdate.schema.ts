import { z } from 'zod';
import { referralFeePricingFormSchema } from './ReferralFeePricingForm.schema';

export const referralHubAgreementUpdateSchema = z.object({
  referralFeePricing: referralFeePricingFormSchema,
});

export type ReferralHubAgreementUpdateSchemaType = z.infer<typeof referralHubAgreementUpdateSchema>;
