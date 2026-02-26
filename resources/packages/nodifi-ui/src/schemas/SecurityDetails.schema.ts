import { NodifiEnumValuesCondition } from '@nodifi/types';
import z from 'zod';

export const securityDetailsSchema = z
  .object({
    condition: z.nativeEnum(NodifiEnumValuesCondition),
    yearOfManufacture: z.string(),
    make: z.string(),
    model: z.string(),
    variant: z.string(),
  })
  .partial();

export type SecurityDetailsSchemaType = z.infer<typeof securityDetailsSchema>;
