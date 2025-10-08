import { t } from '@nodifi/i18n';
import { EquifaxEnumsFormRequestPermissionType, NodifiEnumValuesGender } from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import z from 'zod';
import { EquifaxReportMethodEnum } from '../types';
import { isNull, isOver18 } from '../utils';

export const EquifaxApplicationApplySchema = z
  .discriminatedUnion('reportMethod', [
    z.object({
      reportMethod: z.literal(EquifaxReportMethodEnum.PersonalDetails),
      fileNumber: z.string(),
      fullName: z.string(),
      firstName: z.string().min(1),
      middleName: z.string(),
      lastName: z.string().min(1),
      dateOfBirth: z
        .date()
        .transform(dateInUtc)
        .refine((v) => (isNull(v) ? false : isOver18(v)), {
          message: 'Date of Birth',
        }),
      gender: z
        .nativeEnum(NodifiEnumValuesGender)
        .nullable()
        .transform((val, ctx) => {
          if (isNull(val)) {
            ctx.addIssue({
              code: z.ZodIssueCode.custom,
              path: ['gender'],
              message: t('common.required', { ns: 'fields', field: 'Gender' }),
            });
          }
          return val;
        }),
      driversLicenceNumber: z.string(),
      currentStreetName: z.string().min(1),
      currentStreetType: z.string().min(1),
      currentState: z.string().min(1),
      previousStreetName: z.string(),
      previousStreetType: z.string(),
      previousState: z.string(),
      scorecardId: z.array(z.string()).max(3, t('common.maximumSelected', { ns: 'fields', max: '3' })),
      permissionType: z.nativeEnum(EquifaxEnumsFormRequestPermissionType).nullable(),
      creditFileConsent: z
        .boolean()
        .refine((val) => val, { message: t('common.required', { ns: 'fields', field: 'Written consent' }) }),
      consumerCommercialConsent: z.boolean().optional(),
    }),
    z.object({
      reportMethod: z.literal(EquifaxReportMethodEnum.FileNumber),
      fileNumber: z
        .string()
        .min(1, { message: t('common.required', { ns: 'fields', field: 'File Number' }) })
        .max(10),
      fullName: z.string(),
      firstName: z.string(),
      middleName: z.string(),
      lastName: z.string(),
      gender: z.nativeEnum(NodifiEnumValuesGender).nullable(),
      driversLicenceNumber: z.string(),
      dateOfBirth: z.date({ message: 'Date of Birth' }).nullable(),
      scorecardId: z.array(z.string()).max(3, t('common.maximumSelected', { ns: 'fields', max: '3' })),
      permissionType: z.nativeEnum(EquifaxEnumsFormRequestPermissionType).nullable(),
      creditFileConsent: z.boolean().refine((val) => val, { message: t('string.required', { ns: 'fields' }) }),
      consumerCommercialConsent: z.boolean().optional(),
    }),
  ])
  .superRefine((data, ctx) => {
    if (data.permissionType === EquifaxEnumsFormRequestPermissionType.Consumer && data.scorecardId.length === 0) {
      return ctx.addIssue({
        path: ['scorecardId'],
        code: z.ZodIssueCode.custom,
        message: t('common.required', { ns: 'fields', field: 'At least one scorecard' }),
      });
    }

    if (data.permissionType === EquifaxEnumsFormRequestPermissionType.Commercial && !data.consumerCommercialConsent) {
      return ctx.addIssue({
        path: ['consumerCommercialConsent'],
        code: z.ZodIssueCode.custom,
        message: t('common.required', { ns: 'fields', field: 'Consumer and Commercial consent' }),
      });
    }
  });

export type EquifaxApplicationApplySchemaType = z.infer<typeof EquifaxApplicationApplySchema>;
