import { addressFieldFormSchema } from '@/components';
import { EquifaxReportMethodEnum } from '@/types';
import { NodifiEnumValuesGender } from '@/types/enums';

import { sub } from 'date-fns';
import { t } from 'i18next';
import z from 'zod';
export const EquifaxReportRequestDetailsSchema = z.object({
  reportMethod: z.nativeEnum(EquifaxReportMethodEnum, { required_error: 'Report Method is required' }),
  fileNumber: z.string().optional(),
  firstname: z.string().min(1, { message: 'First name is required' }),
  middlename: z.string(),
  lastname: z.string().min(1, { message: 'Last name is required' }),
  gender: z.nativeEnum(NodifiEnumValuesGender, { required_error: 'Gender is required' }),
  driversLicenseNumber: z.string(),
  employer: z.string(),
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
  currentAddress: addressFieldFormSchema,
  previousAddress: addressFieldFormSchema,
});

export type EquifaxReportRequestDetailsSchemaType = z.infer<typeof EquifaxReportRequestDetailsSchema>;
