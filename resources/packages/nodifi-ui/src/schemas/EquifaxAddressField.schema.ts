import { EquifaxEnumsAddressType } from '@nodifi/types';
import z from 'zod';

export const equifaxAddressFieldFormSchema = z.object({
  placeId: z.string().optional(),
  streetNumber: z.string().nullable(),
  streetName: z.string().optional(),
  streetType: z.string().nullable(),
  suburb: z.string().optional(),
  state: z.string().optional(),
  postcode: z.string().nullable(),
  countryCode: z.string().nullable(),
  unitNumber: z.string().nullable(),
  type: z.nativeEnum(EquifaxEnumsAddressType),
  fullAddress: z.string().optional(),
});

export type EquifaxAddressFieldFormSchemaType = z.infer<typeof equifaxAddressFieldFormSchema>;
