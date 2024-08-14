import { t } from 'i18next';
import z from 'zod';

export const createReferringPartnerFormSchema = z.object({
  groupId: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Referring Partner' }) }),
  referredById: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Referring Person' }) }),
});

export type CreateReferringPartnerFormSchemaType = z.infer<typeof createReferringPartnerFormSchema>;
