import { t } from '@nodifi/i18n';
import { isValidAustralianPhoneNumber } from '@nodifi/utils';
import { z } from 'zod';

export const editIndividualIntroducerSchema = z
  .object({
    introducer: z.boolean(),
    introducerSupport: z.boolean(),
    email: z.string().email({ message: t('common.invalidFormat', '', { ns: 'fields', field: 'Email' }) }),
    phone: z
      .string()
      .nullable()
      .transform((val) => (val === '' ? null : val)),
  })
  .superRefine(({ phone }, ctx) => {
    if (phone && !isValidAustralianPhoneNumber(phone)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('string.phone', { ns: 'fields' }),
        path: ['phone'],
      });
    }
  });

export type EditIndividualIntroducerSchemaType = z.infer<typeof editIndividualIntroducerSchema>;
