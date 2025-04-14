import { isValidAustralianMobileNumber } from '@/utils/common/isValidAustralianMobileNumber';
import { t } from '@nodifi/i18n';
import { NodifiEnumKindsPart } from '@nodifi/types';
import z from 'zod';

export const addPersonConsumerFormSchema = z
  .object({
    partKind: z.enum([NodifiEnumKindsPart.Applicant, NodifiEnumKindsPart.NonBorrowingSpouse], {
      message: t('common.required', { ns: 'fields', field: 'Type' }),
    }),
    selectExisting: z.boolean(),
    existingContact: z.string().optional(),
    personalDetails: z.object({
      firstName: z.string(),
      middleName: z.string(),
      lastName: z.string(),
      phone: z
        .string()
        .refine(isValidAustralianMobileNumber, { message: t('string.mobileNumber', { ns: 'fields' }) })
        .or(z.literal('')),
      email: z.string().email().or(z.literal('')),
    }),
  })
  .superRefine(({ selectExisting, existingContact }, ctx) => {
    if (selectExisting && !existingContact) {
      ctx.addIssue({
        path: ['existingContact'],
        message: t('common.required', { ns: 'fields', field: 'Existing Contact' }),
        code: z.ZodIssueCode.custom,
      });
    }
  });

export type AddPersonConsumerFormSchemaType = z.infer<typeof addPersonConsumerFormSchema>;
