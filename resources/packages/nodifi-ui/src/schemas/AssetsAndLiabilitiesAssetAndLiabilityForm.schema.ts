import { t } from '@nodifi/i18n';
import { NodifiEnumKindsBusiness, NodifiEnumKindsPerson } from '@nodifi/types';
import { z } from 'zod';

export const assetsAndLiabilitiesAssetAndLiabilityFormSchema = z.object({
  assignedTo: z.array(z.string()).min(1, { message: t('common.required', { ns: 'fields', field: 'Assigned to' }) }),
  assignedToKind: z.union([z.literal(NodifiEnumKindsPerson.Person), z.literal(NodifiEnumKindsBusiness.Business)]),
  kind: z.string(),
  value: z.string(),
  description: z.string(),
  year: z.string().nullable(),
  make: z.string(),
  model: z.string(),
  liability: z
    .object({
      id: z.string().optional(),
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
