import { t } from '@nodifi/i18n';
import { isValidACN } from '@nodifi/utils';
import z from 'zod';

export const EquifaxBeneficialOwnershipFormSchema = z.object({
  acn: z
    .string()
    .min(9, { message: t('maskedNumber.acn', { ns: 'fields' }) })
    .or(z.literal(''))
    .refine((val) => isValidACN(val), {
      message: t('common.invalidFormat', { ns: 'fields', field: 'ACN' }),
    }),
});

export type EquifaxBeneficialOwnershipFormSchemaType = z.infer<typeof EquifaxBeneficialOwnershipFormSchema>;
