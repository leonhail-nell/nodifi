import z from 'zod';

export const addressFieldFormSchema = z.object({
  placeId: z.string().optional(),
  streetNumber: z.string().optional(),
  streetName: z.string(),
  streetType: z.string(),
  suburb: z.string().nullable(),
  state: z.string().nullable(),
  postcode: z.string(),
  fullAddress: z.string().optional(),
});

export type AddressFieldFormSchemaType = z.infer<typeof addressFieldFormSchema>;
