import { t } from 'i18next';
import z from 'zod';

export const createReferralFormSummarySchema = z.object({
  referralHubId: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Referral Hub' }) }),
  referralType: z
    .string()
    .min(1, { message: t('common.required', { ns: 'fields', field: 'Referral Type' }) })
    .nullable(),
});

export type CreateReferralFormSummarySchemaType = z.infer<typeof createReferralFormSummarySchema>;
