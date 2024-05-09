import { EnumsPurchasesVendorType } from '@/types/enums';
import { isValidAustralianPhoneNumber } from '@/utils';
import z from 'zod';

export const vendorDetailsSchema = z
  .object({
    vendorFound: z.boolean().or(z.undefined()),
    vendorType: z
      .nativeEnum(EnumsPurchasesVendorType, {
        required_error: 'Vendor Type Required',
      })
      .or(z.undefined()),
    vendorBusiness: z.string().optional(),
    name: z.string().optional(),
    phone: z
      .string()
      .refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' })
      .or(z.literal(''))
      .optional(),
    email: z.string().email().or(z.literal('')).optional(),
    vendorAddress: z.string().optional(),
  })
  .superRefine((value, ctx) => {
    if (value.vendorFound) {
      if (value.vendorType === EnumsPurchasesVendorType.Dealer && !value.vendorBusiness) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Dealership Name required',
          path: ['vendorBusiness'],
        });
      }
      if (!value.name) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Name required',
          path: ['name'],
        });
      }
      if (!value.phone) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Phone required',
          path: ['Phone'],
        });
      }
      if (!value.email) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Email required',
          path: ['email'],
        });
      }
    }
  });

export type VendorDetailsSchemaType = z.infer<typeof vendorDetailsSchema>;
