import { t } from '@nodifi/i18n';
import { isValidAustralianPhoneNumber } from '@nodifi/utils';
import { z } from 'zod';

export const createIndividualSchema = z
  .object({
    firstName: z.string().min(1, t('common.required', { ns: 'fields', field: 'First Name' })),
    middleName: z.string().optional(),
    lastName: z.string().min(1, t('common.required', { ns: 'fields', field: 'Last Name' })),
    preferredName: z.string().optional(),
    phone: z.string().optional(),
    email: z.string().email().or(z.literal('')),
    duplicatesChecked: z.boolean(),
  })
  .superRefine(({ phone }, ctx) => {
    if (!!phone && !isValidAustralianPhoneNumber(phone)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['phone'],
        message: t('string.phone', { ns: 'fields' }),
      });
    }
  });

export type CreateIndividualSchemaType = z.infer<typeof createIndividualSchema>;
