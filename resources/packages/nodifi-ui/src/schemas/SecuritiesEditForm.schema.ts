import { z } from 'zod';
import { additionalInformationSchema } from './AdditionalInformation.schema';
import { purchasePriceSchema } from './PurchasePrice.schema';
import { securityDetailsSchema } from './SecurityDetails.schema';
import { vendorDetailsSchema } from './VendorDetails.schema';

export const securitiesEditFormSchema = z.object({
  kindId: z.string(),
  parentKindId: z.string(),
  vendorDetails: vendorDetailsSchema,
  securityDetails: securityDetailsSchema,
  purchasePrice: purchasePriceSchema,
  additionalInformation: additionalInformationSchema,
});

export type SecuritiesEditFormSchemaType = z.infer<typeof securitiesEditFormSchema>;
