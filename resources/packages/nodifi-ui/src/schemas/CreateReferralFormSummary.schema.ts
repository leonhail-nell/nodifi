import { EnumsReferralType } from '@/types/enums';
import { t } from 'i18next';
import z from 'zod';

export const createReferralFormSummarySchema = z.object({
  referralHubId: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'A Partner' }) }),
  referralType: z.nativeEnum(EnumsReferralType).or(z.null()),
});

export type CreateReferralFormSummarySchemaType = z.infer<typeof createReferralFormSummarySchema>;
