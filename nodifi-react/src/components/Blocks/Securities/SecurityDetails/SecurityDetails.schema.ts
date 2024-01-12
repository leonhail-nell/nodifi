import { NodifiEnumValuesCondition } from '@/types/enums';
import z from 'zod';

export const securityDetailsSchema = z
  .object({
    condition: z.nativeEnum(NodifiEnumValuesCondition),
    nvic: z.string(),
    yearOfManufacture: z.string(),
    make: z.string(),
    model: z.string(),
    variant: z.string(),
    vehicle: z
      .object({
        nvic: z.string(),
        model: z.string(),
        name: z.string(),
        rrp: z.string(),
        year: z.string(),
        tradeLow: z.string(),
        trade: z.string(),
        retail: z.string(),
        classCode: z.string(),
        className: z.string(),
        releaseDate: z.string(),
        adjustedKilometers: z.number(),
        averageKilometers: z.number(),
        averageKilometersFor: z.number(),
        averageKilometersThen: z.number(),
        calculatedKilometers: z.number(),
      })
      .partial()
      .optional(),
  })
  .partial();

export type SecurityDetailsSchemaType = z.infer<typeof securityDetailsSchema>;
