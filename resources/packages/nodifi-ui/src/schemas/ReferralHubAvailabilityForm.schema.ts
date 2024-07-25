import { t } from 'i18next';
import z from 'zod';

export const referralHubAvailabilityFormSchema = z.object({
  referralHubAvailability: z
    .string()
    .min(1, { message: t('common.required', { ns: 'fields', field: 'Referral Hub Availability' }) }),
});

export type ReferralHubAvailabilityFormSchemaType = z.infer<typeof referralHubAvailabilityFormSchema>;
