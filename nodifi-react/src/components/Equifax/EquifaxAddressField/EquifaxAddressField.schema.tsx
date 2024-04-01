import { EquifaxEnumsAddressType } from '@/types/enums';
import z from 'zod';

export const equifaxAddressFieldFormSchema = z.object({
  placeId: z.string().optional(),
  streetNumber: z.string(),
  streetName: z.string(),
  streetType: z.string(),
  suburb: z.string(),
  state: z.string(),
  postcode: z.string(),
  countryCode: z.string(),
  unitNumber: z.string().optional(),
  type: z.nativeEnum(EquifaxEnumsAddressType).optional(),
  fullAddress: z.string().optional(),
});

export type EquifaxAddressFieldFormSchemaType = z.infer<typeof equifaxAddressFieldFormSchema>;
