import { t } from 'i18next';
import z from 'zod';

export const sendFactFindSchema = z.object({
  firstName: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'First Name' }) }),
  lastName: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Last Name' }) }),
  email: z
    .string()
    .email()
    .min(1, { message: t('common.required', { ns: 'fields', field: 'Email' }) }),
});

export type SendFactFindSchemaType = z.infer<typeof sendFactFindSchema>;
