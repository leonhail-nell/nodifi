import { t } from 'i18next';
import { z } from 'zod';

export const assetsAndLiabilitiesAssetFormSchema = z.object({
  assignedTo: z.array(z.string()).min(1, { message: t('common.required', { ns: 'fields', field: 'Assigned to' }) }),
  kind: z.string(),
  value: z.string(),
  financialInstitution: z.string().nullable(),
  otherInstitution: z.string(),
  description: z.string(),
});

export type AssetsAndLiabilitiesAssetFormSchemaType = z.infer<typeof assetsAndLiabilitiesAssetFormSchema>;
