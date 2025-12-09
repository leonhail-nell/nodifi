import { t } from '@nodifi/i18n';
import { NodifiEnumValuesGender, NodifiEnumValuesMaritalStatus } from '@nodifi/types';
import { dateInUtc, isNull, isOver18, isValidAustralianPhoneNumber } from '@nodifi/utils';
import z from 'zod';

export const peopleDetailsSchema = z.object({
  firstName: z.string().max(40, { error: t('string.max', { ns: 'fields', field: 'First Name', max: '40' }) }),
  middleName: z.string().max(40, { error: t('string.max', { ns: 'fields', field: 'Middle Name', max: '40' }) }),
  lastName: z.string().max(40, { error: t('string.max', { ns: 'fields', field: 'Last Name', max: '40' }) }),
  dateOfBirth: z
    .date()
    .nullable()
    .transform(dateInUtc)
    .refine((v) => (isNull(v) ? true : isOver18(v)), {
      error: t('date.over18', { ns: 'fields' }),
    }),
  phone: z.string().refine(isValidAustralianPhoneNumber, { error: 'Invalid phone number' }).or(z.literal('')),
  otherPhone: z.string().refine(isValidAustralianPhoneNumber, { error: 'Invalid phone number' }).or(z.literal('')),
  email: z
    .string()
    .email()
    .max(255, { error: t('string.max', { ns: 'fields', field: 'Email', max: '255' }) })
    .or(z.literal('')),
  gender: z
    .union([
      z.literal(NodifiEnumValuesGender.Male),
      z.literal(NodifiEnumValuesGender.Female),
      z.literal(NodifiEnumValuesGender.Other),
    ])
    .nullable(),
  maritalStatus: z
    .union([
      z.literal(NodifiEnumValuesMaritalStatus.Single),
      z.literal(NodifiEnumValuesMaritalStatus.DeFacto),
      z.literal(NodifiEnumValuesMaritalStatus.Married),
    ])
    .nullable(),
  isSoleTrader: z.boolean().nullable(),
  knownByPreviousName: z.boolean().nullable(),
  otherFirstName: z
    .string()
    .max(255, { error: t('string.max', { ns: 'fields', field: 'Previous First Name', max: '255' }) }),
  otherMiddleName: z
    .string()
    .max(255, { error: t('string.max', { ns: 'fields', field: 'Previous Middle Name', max: '255' }) }),
  otherLastName: z
    .string()
    .max(255, { error: t('string.max', { ns: 'fields', field: 'Previous Last Name', max: '255' }) }),
});

export type PeopleDetailsSchemaType = z.infer<typeof peopleDetailsSchema>;
