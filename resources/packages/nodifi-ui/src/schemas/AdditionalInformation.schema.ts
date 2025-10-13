import { t } from '@nodifi/i18n';
import { NodifiEnumBodyType, NodifiEnumFuelType, NodifiEnumTransmission, NodifiEnumValuesState } from '@nodifi/types';
import { isNonFutureDate } from '@nodifi/utils';
import { z } from 'zod';

export const additionalInformationSchema = z.object({
  nvic: z.string().max(20, { message: t('string.max', { ns: 'fields', field: 'NVIC', max: '20' }) }),
  vin: z.string().length(17, { message: 'VIN must be 17 characters long' }).or(z.literal('')),
  serialNumber: z.string().max(50, { message: t('string.max', { ns: 'fields', field: 'Serial Number', max: '50' }) }),
  engineNumber: z.string().max(255, { message: t('string.max', { ns: 'fields', field: 'Engine number', max: '255' }) }),
  hin: z.string().max(14, { message: t('string.max', { ns: 'fields', field: 'HIN', max: '14' }) }),
  registrationNumber: z
    .string()
    .max(20, { message: t('string.max', { ns: 'fields', field: 'Registration number', max: '20' }) }),
  registrationState: z.nativeEnum(NodifiEnumValuesState).nullable(),
  buildDate: z
    .date()
    .refine(isNonFutureDate, { message: 'Build date cannot be in the future' })
    .or(z.undefined())
    .nullable(),
  complianceDate: z
    .date()
    .refine(isNonFutureDate, { message: 'Compliance date cannot be in the future' })
    .or(z.undefined())
    .nullable(),
  colour: z.string().max(100, { message: t('string.max', { ns: 'fields', field: 'Colour', max: '100' }) }),
  bodyType: z.nativeEnum(NodifiEnumBodyType).nullable(),
  transmission: z.nativeEnum(NodifiEnumTransmission).nullable(),
  odometer: z.string().or(z.undefined()),
  hours: z.string().or(z.undefined()),
  fuelType: z.nativeEnum(NodifiEnumFuelType).nullable(),
});

export type AdditionalInformationSchemaType = z.infer<typeof additionalInformationSchema>;
