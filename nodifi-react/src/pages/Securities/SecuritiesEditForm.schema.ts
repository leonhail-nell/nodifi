import { additionalInformationSchema } from '@/components/Blocks/Securities/AdditionalInformation';
import { purchasePriceSchema } from '@/components/Blocks/Securities/PurchasePrice';
import { securityDetailsSchema } from '@/components/Blocks/Securities/SecurityDetails';
import { vendorDetailsSchema } from '@/components/Blocks/Securities/VendorDetails';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { z } from 'zod';

export const securitiesEditFormSchema = z.discriminatedUnion('parentKindId', [
  z.object({
    kind: z.string().or(z.undefined()),
    parentKindId: z.literal(NodifiEnumKindsPurchase.MotorVehicle),
    vendorDetails: vendorDetailsSchema,
    securityDetails: securityDetailsSchema,
    purchasePrice: purchasePriceSchema,
    additionalInformation: additionalInformationSchema,
  }),
  z.object({
    kind: z.string().or(z.undefined()),
    parentKindId: z.literal(NodifiEnumKindsPurchase.HeavyVehicles),
    vendorDetails: vendorDetailsSchema,
    securityDetails: securityDetailsSchema,
    purchasePrice: purchasePriceSchema,
    additionalInformation: additionalInformationSchema,
  }),
  z.object({
    kind: z.string().or(z.undefined()),
    parentKindId: z.literal(NodifiEnumKindsPurchase.YellowGoods),
    vendorDetails: vendorDetailsSchema,
    securityDetails: securityDetailsSchema,
    purchasePrice: purchasePriceSchema,
    additionalInformation: additionalInformationSchema,
  }),
  z.object({
    kind: z.string().or(z.undefined()),
    parentKindId: z.literal(NodifiEnumKindsPurchase.AgriculturalMachinery),
    vendorDetails: vendorDetailsSchema,
    securityDetails: securityDetailsSchema,
    purchasePrice: purchasePriceSchema,
    additionalInformation: additionalInformationSchema,
  }),
  z.object({
    kind: z.string().or(z.undefined()),
    parentKindId: z.literal(NodifiEnumKindsPurchase.OtherEquipment),
    vendorDetails: vendorDetailsSchema,
    securityDetails: securityDetailsSchema,
    purchasePrice: purchasePriceSchema,
    additionalInformation: additionalInformationSchema,
  }),
  z.object({
    kind: z.string().or(z.undefined()),
    parentKindId: z.literal(NodifiEnumKindsPurchase.LeisureGoods),
    vendorDetails: vendorDetailsSchema,
    securityDetails: securityDetailsSchema,
    purchasePrice: purchasePriceSchema,
    additionalInformation: additionalInformationSchema,
  }),
]);

export type SecuritiesEditFormSchemaType = z.infer<typeof securitiesEditFormSchema>;
