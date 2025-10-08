import { t } from '@nodifi/i18n';
import { NodifiEnumValuesGender, NodifiEnumValuesMaritalStatus } from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import z from 'zod';
import { isNull, isOver18, isValidAustralianPhoneNumber } from '../utils';

export const peopleDetailsSchema = z.object({
  firstName: z.string(),
  middleName: z.string(),
  lastName: z.string(),
  dateOfBirth: z
    .date()
    .nullable()
    .transform(dateInUtc)
    .refine((v) => (isNull(v) ? true : isOver18(v)), {
      message: t('date.over18', { ns: 'fields' }),
    }),
  phone: z.string().refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' }).or(z.literal('')),
  otherPhone: z.string().refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' }).or(z.literal('')),
  email: z.string().email().or(z.literal('')),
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
  knownByPreviousName: z.boolean().nullable(),
  otherFirstName: z.string(),
  otherMiddleName: z.string(),
  otherLastName: z.string(),
});

export type PeopleDetailsSchemaType = z.infer<typeof peopleDetailsSchema>;
