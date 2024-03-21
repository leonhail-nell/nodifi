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
  .superRefine(({ selectExisting, personId }, ctx) => {
    if (selectExisting && personId === '') {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('autocomplete.keyContact', { ns: 'fields' }),
        path: ['personId'],
      });
    }
  });

export type AddPersonSchemaType = z.infer<typeof addPersonSchema>;
