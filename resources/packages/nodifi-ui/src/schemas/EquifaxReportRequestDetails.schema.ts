import { t } from '@nodifi/i18n';
import { EquifaxEnumsGender } from '@nodifi/types';
import { sub } from 'date-fns';
import z from 'zod';
import { EquifaxReportMethodEnum } from '../types';
import { equifaxAddressFieldFormSchema } from './EquifaxAddressField.schema';

export const EquifaxReportRequestDetailsSchema = z
  .object({
    reportMethod: z.nativeEnum(EquifaxReportMethodEnum, { required_error: 'Report Method is required' }),
    fileNumber: z.string().optional().nullable(),
    firstGivenName: z.string().optional(),
    otherGivenName: z.string().optional().nullable(),
    familyName: z.string().optional(),
    gender: z.nativeEnum(EquifaxEnumsGender).or(z.undefined()).nullable(),
    driversLicenceNumber: z
      .string()
      .max(9, 'Drivers licence number must contain at most 9 digits')
      .optional()
      .nullable(),
    employerName: z.string().optional().nullable(),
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
      .optional(),
    currentAddress: equifaxAddressFieldFormSchema,
    previousAddress: equifaxAddressFieldFormSchema,
  })
  .superRefine((data, ctx) => {
    if (data.reportMethod === EquifaxReportMethodEnum.PersonalDetails) {
      if (!data.firstGivenName) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'First name is required',
          path: ['firstGivenName'],
        });
      }
      if (!data.familyName) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Last name is required',
          path: ['familyName'],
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
      if (!data?.currentAddress?.streetName || !data?.currentAddress.suburb || !data?.currentAddress.state) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Please complete the required address fields',
          path: ['currentAddress.root'],
        });
      }
      if (!data.currentAddress?.streetName) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Required',
          path: ['currentAddress.streetName'],
        });
      }
      if (!data.currentAddress?.suburb) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Required',
          path: ['currentAddress.suburb'],
        });
      }
      if (!data.currentAddress?.state) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Required',
          path: ['currentAddress.state'],
        });
      }
      if (!data.currentAddress?.countryCode) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Required',
          path: ['currentAddress.countryCode'],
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
