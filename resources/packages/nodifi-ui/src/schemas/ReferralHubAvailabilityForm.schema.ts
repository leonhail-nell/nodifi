import { availabilityTypes } from '@/constants';
import { t } from '@nodifi/i18n';
import z from 'zod';

export const referralHubAvailabilityFormSchema = z.object({
  availabilityType: z
    .nativeEnum(availabilityTypes, {
      required_error: t('common.required', { ns: 'fields', field: 'Referral Hub Availability' }),
    })
    .or(z.literal('')),
});

export type ReferralHubAvailabilityFormSchemaType = z.infer<typeof referralHubAvailabilityFormSchema>;
