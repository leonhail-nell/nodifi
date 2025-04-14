import { t } from '@nodifi/i18n';
import z from 'zod';
import { personalDetailsFormSchema } from './PersonalDetailsForm.schema';

export const addPersonSchema = z
  .object({
    selectExisting: z.boolean(),
    personId: z.string(),
    role: z.string(),
    personalDetails: personalDetailsFormSchema,
    purpose: z.string().optional(),
  })
  .superRefine(({ selectExisting, personId }, ctx) => {
    if (selectExisting && personId === '') {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('common.required', { ns: 'fields', field: 'An existing person' }),
        path: ['personId'],
      });
    }
  });

export type AddPersonSchemaType = z.infer<typeof addPersonSchema>;
