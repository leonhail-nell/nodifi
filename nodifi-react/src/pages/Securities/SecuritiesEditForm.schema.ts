import { additionalInformationSchema } from '@/components/Blocks/common/AdditionalInformation';
import { vendorDetailsSchema } from '@/components/Blocks/common/VendorDetails';
import { securityDetailsSchema } from '@/components/Securities/SecurityDetails.schema';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { z } from 'zod';

export const securitiesEditFormSchema = z.discriminatedUnion('kind', [
  z.object({
    kind: z.literal(NodifiEnumKindsPurchase.MotorVehicle),
    vendorDetails: vendorDetailsSchema,
    securityDetails: securityDetailsSchema,
    additionalInformation: additionalInformationSchema,
  }),
  z.object({
    kind: z.literal(NodifiEnumKindsPurchase.HeavyVehicles),
    vendorDetails: vendorDetailsSchema,
    securityDetails: securityDetailsSchema,
    additionalInformation: additionalInformationSchema,
  }),
  z.object({
    kind: z.literal(NodifiEnumKindsPurchase.YellowGoods),
    vendorDetails: vendorDetailsSchema,
    securityDetails: securityDetailsSchema,
    additionalInformation: additionalInformationSchema,
  }),
  z.object({
    kind: z.literal(NodifiEnumKindsPurchase.AgriculturalMachinery),
    vendorDetails: vendorDetailsSchema,
    securityDetails: securityDetailsSchema,
    additionalInformation: additionalInformationSchema,
  }),
  z.object({
    kind: z.literal(NodifiEnumKindsPurchase.OtherEquipment),
    vendorDetails: vendorDetailsSchema,
    securityDetails: securityDetailsSchema,
    additionalInformation: additionalInformationSchema,
  }),
  z.object({
    kind: z.literal(NodifiEnumKindsPurchase.LeisureGoods),
    vendorDetails: vendorDetailsSchema,
    securityDetails: securityDetailsSchema,
    additionalInformation: additionalInformationSchema,
  }),
]);

export type SecuritiesEditFormSchemaType = z.infer<typeof securitiesEditFormSchema>;
