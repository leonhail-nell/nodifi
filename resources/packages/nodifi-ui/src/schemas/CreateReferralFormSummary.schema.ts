import { t } from '@nodifi/i18n';
import z from 'zod';

export const createReferralFormSummarySchema = z.object({
  referralHubId: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'A Partner' }) }),
});

export type CreateReferralFormSummarySchemaType = z.infer<typeof createReferralFormSummarySchema>;
