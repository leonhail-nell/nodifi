import { t } from '@nodifi/i18n';
import z from 'zod';

export const createSmsSchema = z
  .object({
    recipientId: z.string(),
    mobileNumber: z.string(),
    message: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'A message' }) }),
  })
  .superRefine(({ recipientId, mobileNumber }, ctx) => {
    if (!(recipientId || mobileNumber)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['recipientId'],
        message: t('common.required', { ns: 'fields', field: 'A mobile number or existing recipient' }),
      });
    }
  });

export type CreateSmsSchemaType = z.infer<typeof createSmsSchema>;
