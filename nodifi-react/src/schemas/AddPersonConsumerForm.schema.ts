import { NodifiEnumKindsPart } from '@/types/enums';
import { isValidAustralianMobileNumber } from '@/utils';
import { t } from 'i18next';
import z from 'zod';

export const addPersonConsumerFormSchema = z.object({
  partKind: z.enum([NodifiEnumKindsPart.Applicant, NodifiEnumKindsPart.NonBorrowingSpouse], {
    message: t('common.required', { ns: 'fields', field: 'Type' }),
  }),
  personalDetails: z.object({
    firstName: z.string(),
    middleName: z.string(),
    lastName: z.string(),
    mobileNumber: z
      .string()
      .refine(isValidAustralianMobileNumber, { message: t('string.mobileNumber', { ns: 'fields' }) })
      .or(z.literal('')),
    email: z.string().email().or(z.literal('')),
  }),
});

export type AddPersonConsumerType = z.infer<typeof addPersonConsumerFormSchema>;
