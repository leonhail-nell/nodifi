import { z } from 'zod';
import { referralFeePricingFormSchema } from './ReferralFeePricingForm.schema';
import { referralHubAvailabilityFormSchema } from './ReferralHubAvailabilityForm.schema';

export const marketplaceSettingsSchema = z.object({
  referralHubAvailability: referralHubAvailabilityFormSchema,
  referralFeePricing: referralFeePricingFormSchema,
});

export type MarketplaceSettingsSchemaType = z.infer<typeof marketplaceSettingsSchema>;
