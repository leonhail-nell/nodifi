import { NodifiEnumKindsBusiness, NodifiEnumKindsPerson } from '@/types/enums';
import { t } from 'i18next';
import { z } from 'zod';

export const assetsAndLiabilitiesAssetFormSchema = z.object({
  assignedTo: z.array(z.string()).min(1, { message: t('common.required', { ns: 'fields', field: 'Assigned to' }) }),
  assignedToKind: z.union([z.literal(NodifiEnumKindsPerson.Person), z.literal(NodifiEnumKindsBusiness.Business)]),
  kind: z.string(),
  value: z.string(),
  financialInstitution: z.string().nullable(),
  otherInstitution: z.string(),
  description: z.string(),
});

export type AssetsAndLiabilitiesAssetFormSchemaType = z.infer<typeof assetsAndLiabilitiesAssetFormSchema>;
