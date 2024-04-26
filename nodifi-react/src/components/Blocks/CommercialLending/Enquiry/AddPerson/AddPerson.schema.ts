import { isValidAustralianPhoneNumber } from '@/utils/common/isValidAustralianPhoneNumber';
import { t } from 'i18next';
import z from 'zod';
import { personalDetailsSchema } from '../PersonalDetails/PersonalDetails.schema';

export const addPersonSchema = z
  .object({
    selectExisting: z.boolean(),
    personId: z.string(),
    role: z.string(),
    personalDetails: personalDetailsSchema,
  })
  .superRefine(({ selectExisting, personId, personalDetails }, ctx) => {
    if (selectExisting && personId === '') {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('autocomplete.keyContact', { ns: 'fields' }),
        path: ['personId'],
      });
    }

    if (!selectExisting && personalDetails.phone !== '' && !isValidAustralianPhoneNumber(personalDetails.phone)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('string.phone', { ns: 'fields' }),
        path: ['personalDetails', 'phone'],
      });
    }
  });

export type AddPersonSchemaType = z.infer<typeof addPersonSchema>;
