import { t } from '@nodifi/i18n';
import z from 'zod';

export const sendFactFindSchema = z.object({
  email: z
    .string()
    .email()
    .min(1, { message: t('common.required', { ns: 'fields', field: 'Email' }) }),
});

export type SendFactFindSchemaType = z.infer<typeof sendFactFindSchema>;
