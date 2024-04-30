import { NodifiEnumValuesGender, NodifiEnumValuesMaritalStatus } from '@/types/enums';
import { isValidAustralianPhoneNumber } from '@/utils';
import { dateInUtc } from '@/utils/common/dateInUtc';
import z from 'zod';

export const peopleDetailsSchema = z.object({
  firstName: z.string(),
  middleName: z.string(),
  lastName: z.string(),
  dateOfBirth: z.date().or(z.null()).transform(dateInUtc),
  phone: z.string().refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' }).or(z.literal('')),
  otherPhone: z.string().refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' }).or(z.literal('')),
  email: z.string().email().or(z.literal('')),
  gender: z
    .union([
      z.literal(NodifiEnumValuesGender.Male),
      z.literal(NodifiEnumValuesGender.Female),
      z.literal(NodifiEnumValuesGender.Other),
    ])
    .or(z.null()),
  maritalStatus: z
    .union([
      z.literal(NodifiEnumValuesMaritalStatus.Single),
      z.literal(NodifiEnumValuesMaritalStatus.DeFacto),
      z.literal(NodifiEnumValuesMaritalStatus.Married),
    ])
    .or(z.null()),
});

export type PeopleDetailsSchemaType = z.infer<typeof peopleDetailsSchema>;
