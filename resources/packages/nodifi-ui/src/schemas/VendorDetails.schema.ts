import { t } from '@nodifi/i18n';
import { EnumsPurchasesVendorType } from '@nodifi/types';
import z from 'zod';
import { isValidAustralianPhoneNumber } from '../utils';
import { addressFieldFormSchema } from './AddressField.schema';

export const vendorDetailsSchema = z.object({
  vendorFound: z.boolean().or(z.undefined()),
  vendorType: z
    .nativeEnum(EnumsPurchasesVendorType, {
      required_error: 'Vendor Type Required',
    })
    .or(z.undefined()),
  vendorBusiness: z.string(),
  name: z.string(),
  phone: z
    .string()
    .refine((value) => isValidAustralianPhoneNumber(value), { message: t('string.phone', { ns: 'fields' }) })
    .or(z.literal('')),
  email: z.string().email().or(z.literal('')),
  vendorAddress: addressFieldFormSchema.nullable(),
});

export type VendorDetailsSchemaType = z.infer<typeof vendorDetailsSchema>;
