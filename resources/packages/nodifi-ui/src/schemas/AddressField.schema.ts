import { t } from '@nodifi/i18n';
import z from 'zod';

export const addressFieldFormSchema = z.object({
  placeId: z.string().optional(),
  streetNumber: z
    .string()
    .max(40, { error: t('string.max', { ns: 'fields', field: 'Street Number', max: '40' }) })
    .optional(),
  streetName: z.string().nullable(),
  streetType: z
    .string()
    .max(50, { error: t('string.max', { ns: 'fields', field: 'Street Type', max: '50' }) })
    .nullable(),
  suburb: z
    .string()
    .max(80, { error: t('string.max', { ns: 'fields', field: 'Suburb', max: '80' }) })
    .nullable(),
  state: z.string().nullable(),
  postcode: z.string().nullable(),
  fullAddress: z.string().optional(),
});

export type AddressFieldFormSchemaType = z.infer<typeof addressFieldFormSchema>;
