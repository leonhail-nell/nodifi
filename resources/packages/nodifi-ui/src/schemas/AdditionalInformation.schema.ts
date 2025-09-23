import { NodifiEnumBodyType, NodifiEnumFuelType, NodifiEnumTransmission, NodifiEnumValuesState } from '@nodifi/types';
import { z } from 'zod';
import { isNonFutureDate } from '../utils';

export const additionalInformationSchema = z.object({
  nvic: z.string(),
  vin: z.string().length(17, { message: 'VIN must be 17 characters long' }).or(z.literal('')),
  serialNumber: z.string(),
  engineNumber: z.string(),
  hin: z.string().max(14, { message: 'HIN must contain at most 14 digits' }),
  registrationNumber: z.string(),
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
  colour: z.string(),
  bodyType: z.nativeEnum(NodifiEnumBodyType).nullable(),
  transmission: z.nativeEnum(NodifiEnumTransmission).nullable(),
  odometer: z.string().or(z.undefined()),
  hours: z.string().or(z.undefined()),
  fuelType: z.nativeEnum(NodifiEnumFuelType).nullable(),
});

export type AdditionalInformationSchemaType = z.infer<typeof additionalInformationSchema>;
