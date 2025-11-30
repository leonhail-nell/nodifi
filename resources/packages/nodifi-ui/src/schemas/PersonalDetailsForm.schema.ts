import { t } from '@nodifi/i18n';
import { isValidAustralianPhoneNumber } from '@nodifi/utils';
import z from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const personalDetailsFormSchema = z
  .object({
    firstName: z.string(),
    middleName: z.string(),
    lastName: z.string(),
    phone: z.string(),
    email: z.string().email().or(z.literal('')),
    address: addressFieldFormSchema,
    isSoleTrader: z.boolean().optional(),
  })
  .superRefine(({ phone }, ctx) => {
    if (phone !== '' && !isValidAustralianPhoneNumber(phone)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('string.phone', { ns: 'fields' }),
        path: ['phone'],
      });
    }
  });

export type PersonalDetailsFormSchemaType = z.infer<typeof personalDetailsFormSchema>;
