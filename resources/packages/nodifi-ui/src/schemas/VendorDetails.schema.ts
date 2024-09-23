import { EnumsPurchasesVendorType } from '@/types/enums';
import { isValidAustralianPhoneNumber } from '@/utils';
import { t } from 'i18next';
import z from 'zod';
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
