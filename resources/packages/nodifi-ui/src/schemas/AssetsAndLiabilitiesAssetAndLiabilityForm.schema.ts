import { t } from 'i18next';
import { z } from 'zod';

export const assetsAndLiabilitiesAssetAndLiabilityFormSchema = z.object({
  assignTo: z.array(z.string()).min(1, { message: t('common.required', { ns: 'fields', field: 'Assigned to' }) }),
  assetDetails: z.object({
    kind: z.string(),
    assetValue: z.string(),
    description: z.string(),
    yearOfManufacture: z.string().nullable(),
    make: z.string(),
    model: z.string(),
  }),
  liabilityDetails: z
    .object({
      kind: z.string(),
      description: z.string(),
      amountOwing: z.string(),
      creditLimit: z.string(),
      amountFinanced: z.string(),
      financialInstitution: z.string().nullable(),
      otherInstitution: z.string(),
      toBePaidOut: z.boolean().nullable(),
      paymentAmount: z.string(),
      paymentFrequency: z.string().nullable(),
    })
    .nullable(),
});

export type AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType = z.infer<
  typeof assetsAndLiabilitiesAssetAndLiabilityFormSchema
>;
