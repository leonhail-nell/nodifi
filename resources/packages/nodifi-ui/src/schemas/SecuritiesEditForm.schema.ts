import { z } from 'zod';
import { additionalInformationSchema } from './AdditionalInformation.schema';
import { addressFieldFormSchema } from './AddressField.schema';
import { purchasePriceSchema } from './PurchasePrice.schema';
import { securityDetailsSchema } from './SecurityDetails.schema';
import { valuationSchema } from './Valuation.schema';
import { vendorDetailsSchema } from './VendorDetails.schema';

export const securitiesEditFormSchema = z.object({
  kindId: z.string(),
  parentKindId: z.string(),
  vendorDetails: vendorDetailsSchema,
  securityDetails: securityDetailsSchema,
  purchasePrice: purchasePriceSchema,
  additionalInformation: additionalInformationSchema,
  propertyAddress: addressFieldFormSchema,
  valuation: valuationSchema,
});

export type SecuritiesEditFormSchemaType = z.infer<typeof securitiesEditFormSchema>;
