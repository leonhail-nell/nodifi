import { NodifiEnumValuesGender, NodifiEnumValuesMaritalStatus } from '@/types/enums';
import { isValidAustralianPhoneNumber } from '@/utils';
import z from 'zod';

export const peopleDetailsSchema = z.object({
  firstname: z.string(),
  middleName: z.string(),
  lastname: z.string(),
  dateOfBirth: z.date().or(z.undefined()),
  phone: z.string().refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' }).or(z.literal('')),
  otherPhone: z.string().refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' }).or(z.literal('')),
  email: z.string().email().or(z.literal('')),
  gender: z
    .union([
      z.literal(NodifiEnumValuesMaritalStatus.Single),
      z.literal(NodifiEnumValuesMaritalStatus.DeFacto),
      z.literal(NodifiEnumValuesMaritalStatus.Single),
    ])
    .or(z.undefined()),
  maritalStatus: z
    .union([
      z.literal(NodifiEnumValuesGender.Male),
      z.literal(NodifiEnumValuesGender.Female),
      z.literal(NodifiEnumValuesGender.Other),
    ])
    .or(z.undefined()),
});

export type PeopleDetailsSchemaType = z.infer<typeof peopleDetailsSchema>;
