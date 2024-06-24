import { NodifiEnumBodyType, NodifiEnumFuelType, NodifiEnumTransmission, NodifiEnumValuesState } from '@/types/enums';
import { isNonFutureDate, isValidVIN } from '@/utils';
import { z } from 'zod';

export const additionalInformationSchema = z.object({
  nvic: z.string(),
  vin: z.string().refine(isValidVIN, { message: 'Invalid VIN' }),
  serialNumber: z.string(),
  engineNumber: z.string(),
  hin: z.string(),
  registrationNumber: z.string(),
  registrationState: z.nativeEnum(NodifiEnumValuesState).or(z.undefined()),
  buildDate: z.date().refine(isNonFutureDate, { message: 'Build date cannot be in the future' }).or(z.undefined()),
  complianceDate: z
    .date()
    .refine(isNonFutureDate, { message: 'Compliance date cannot be in the future' })
    .or(z.undefined()),
  colour: z.string(),
  bodyType: z.nativeEnum(NodifiEnumBodyType).or(z.undefined()),
  transmission: z.nativeEnum(NodifiEnumTransmission).or(z.undefined()),
  odometer: z.string().or(z.undefined()),
  hours: z.string().or(z.undefined()),
  fuelType: z.nativeEnum(NodifiEnumFuelType).or(z.undefined()),
});

export type AdditionalInformationSchemaType = z.infer<typeof additionalInformationSchema>;
