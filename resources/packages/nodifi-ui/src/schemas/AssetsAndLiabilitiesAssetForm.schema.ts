import { z } from 'zod';

export const assetsAndLiabilitiesAssetFormSchema = z.object({
  assignTo: z.array(z.string()).min(1),
  assetDetails: z.object({
    assetValue: z.string(),
    financialInstitution: z.string().nullable(),
    otherInstitution: z.string(),
    description: z.string(),
  }),
});

export type AssetsAndLiabilitiesAssetFormSchemaType = z.infer<typeof assetsAndLiabilitiesAssetFormSchema>;
