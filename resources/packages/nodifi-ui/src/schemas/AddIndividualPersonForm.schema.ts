import { t } from '@nodifi/i18n';
import { isValidAustralianPhoneNumber } from '@nodifi/utils';
import z from 'zod';

export const addIndividualPersonFormSchema = z
  .object({
    firstName: z.string(),
    lastName: z.string(),
    phone: z.string(),
    email: z.email().or(z.literal('')),
    duplicateChecked: z.boolean(),
    selectExisting: z.boolean(),
    selectedPerson: z.string(),
    selectedIndividual: z.string(),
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

export type AddIndividualPersonFormSchemaType = z.infer<typeof addIndividualPersonFormSchema>;
