import { isValidAustralianPhoneNumber } from '@/utils';
import { t } from 'i18next';
import z from 'zod';
import { addressFieldFormSchema } from '../../../../Forms/AddressField/AddressField.schema';

export const personalDetailsSchema = z
  .object({
    firstName: z.string(),
    middleName: z.string(),
    lastName: z.string(),
    phone: z.string(),
    email: z.string().email().or(z.literal('')),
    address: addressFieldFormSchema,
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

export type PersonalDetailsSchemaType = z.infer<typeof personalDetailsSchema>;
