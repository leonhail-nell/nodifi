import { equifaxAddressFieldFormSchema } from '@/components';
import { EquifaxReportMethodEnum } from '@/types';
import { EquifaxEnumsAddressType, EquifaxEnumsGender } from '@/types/enums';
import { sub } from 'date-fns';
import { t } from 'i18next';
import z from 'zod';

export const EquifaxReportRequestDetailsSchema = z
  .object({
    reportMethod: z.nativeEnum(EquifaxReportMethodEnum, { required_error: 'Report Method is required' }),
    fileNumber: z.string().optional(),
    firstGivenName: z.string().min(1, { message: 'First name is required' }).or(z.undefined()),
    otherGivenName: z.string().optional(),
    familyName: z.string().min(1, { message: 'Last name is required' }).or(z.undefined()),
    gender: z.nativeEnum(EquifaxEnumsGender).or(z.undefined()),
    driversLicenceNumber: z.string().optional(),
    employerName: z.string().optional(),
    dateOfBirth: z
      .date()
      .refine(
        (value) => {
          if (value === undefined) return true;
          return value <= sub(new Date(), { years: 18 });
        },
        {
          message: t('date.over18', { ns: 'fields' }),
        }
      )
      .or(z.undefined()),
    currentAddress: z
      .object({
        placeId: z.string(),
        streetNumber: z.string(),
        streetName: z.string().min(1, { message: 'Required' }),
        streetType: z.string(),
        suburb: z.string().min(1, { message: 'Required' }),
        state: z.string().min(1, { message: 'Required' }),
        postcode: z.string(),
        countryCode: z.string().min(1, { message: 'Required' }),
        unitNumber: z.string(),
        type: z.nativeEnum(EquifaxEnumsAddressType),
        fullAddress: z.string(),
      })
      .or(z.undefined()),
    previousAddress: equifaxAddressFieldFormSchema,
  })
  .superRefine((data, ctx) => {
    if (data.reportMethod === EquifaxReportMethodEnum.PersonalDetails) {
      if (!data?.currentAddress?.streetName || !data?.currentAddress.suburb || !data?.currentAddress.state) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Please complete the required address fields',
          path: ['currentAddress.root'],
        });
      }
      if (!data.gender) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Gender is required',
          path: ['gender'],
        });
      }
      if (!data.dateOfBirth) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Date of birth is required',
          path: ['dateOfBirth'],
        });
      }
    } else {
      if (!data.fileNumber) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'File number is required',
          path: ['fileNumber'],
        });
      }
    }
  });

export type EquifaxReportRequestDetailsSchemaType = z.infer<typeof EquifaxReportRequestDetailsSchema>;
