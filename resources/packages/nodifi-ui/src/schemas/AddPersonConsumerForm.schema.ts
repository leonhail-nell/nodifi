import { t } from '@nodifi/i18n';
import { NodifiEnumKindsPart } from '@nodifi/types';
import { isValidAustralianMobileNumber } from '@nodifi/utils';
import z from 'zod';

export const addPersonConsumerFormSchema = z
  .object({
    partKind: z.enum([NodifiEnumKindsPart.Applicant, NodifiEnumKindsPart.NonBorrowingSpouse], {
      error: t('common.required', { ns: 'fields', field: 'Type' }),
    }),
    selectExisting: z.boolean(),
    existingContact: z.string().optional(),
    personalDetails: z.object({
      firstName: z.string(),
      middleName: z.string(),
      lastName: z.string(),
      phone: z
        .string()
        .refine(isValidAustralianMobileNumber, { error: t('string.mobileNumber', { ns: 'fields' }) })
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

export const addPersonConsumerDrawerSchema = z.discriminatedUnion('selectExisting', [
  z.object({
    selectExisting: z.literal(true),
    partKind: z.enum([NodifiEnumKindsPart.Applicant, NodifiEnumKindsPart.NonBorrowingSpouse]),
    existingIndividual: z.string().optional(),
    existingContact: z.string().optional(),
  }),
  z.object({
    selectExisting: z.literal(false),
    partKind: z.enum([NodifiEnumKindsPart.Applicant, NodifiEnumKindsPart.NonBorrowingSpouse]),
    personalDetails: z.object({
      firstName: z.string(),
      middleName: z.string(),
      lastName: z.string(),
      phone: z.string(),
      email: z.string(),
    }),
    duplicateChecked: z.boolean(),
  }),
]);

export type AddPersonConsumerDrawerSchemaType = z.infer<typeof addPersonConsumerDrawerSchema>;
