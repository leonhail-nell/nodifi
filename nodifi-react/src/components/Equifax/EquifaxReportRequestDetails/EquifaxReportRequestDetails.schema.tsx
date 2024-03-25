import { equifaxAddressFieldFormSchema } from '@/components';
import { EquifaxReportMethodEnum } from '@/types';
import { EquifaxEnumsAddressType, EquifaxEnumsGender } from '@/types/enums';

import { sub } from 'date-fns';
import { t } from 'i18next';
import z from 'zod';
export const EquifaxReportRequestDetailsSchema = z.object({
  reportMethod: z.nativeEnum(EquifaxReportMethodEnum, { required_error: 'Report Method is required' }),
  fileNumber: z.string().optional(),
  firstGivenName: z.string().min(1, { message: 'First name is required' }),
  otherGivenName: z.string(),
  familyName: z.string().min(1, { message: 'Last name is required' }),
  gender: z.nativeEnum(EquifaxEnumsGender, { required_error: 'Gender is required' }),
  driversLicenceNumber: z.string().min(1, { message: 'Drivers licence is required' }),
  employerName: z.string().min(1, { message: 'Employer is required' }),
  dateOfBirth: z.date().refine(
    (value) => {
      if (value === undefined) return true;
      return value <= sub(new Date(), { years: 18 });
    },
    {
      message: t('date.over18', { ns: 'fields' }),
    }
  ),
  currentAddress: z.object({
    placeId: z.string().optional(),
    streetNumber: z.string().min(1, { message: 'Required' }),
    streetName: z.string().min(1, { message: 'Required' }),
    streetType: z.string().min(1, { message: 'Required' }),
    suburb: z.string().min(1, { message: 'Required' }),
    state: z.string().min(1, { message: 'Required' }),
    postcode: z.string().min(1, { message: 'Required' }),
    countryCode: z.string().min(1, { message: 'Required' }),
    unitNumber: z.string().min(1, { message: 'Required' }),
    type: z.nativeEnum(EquifaxEnumsAddressType),
    fullAddress: z.string().optional(),
  }),
  previousAddress: equifaxAddressFieldFormSchema,
});

export type EquifaxReportRequestDetailsSchemaType = z.infer<typeof EquifaxReportRequestDetailsSchema>;
