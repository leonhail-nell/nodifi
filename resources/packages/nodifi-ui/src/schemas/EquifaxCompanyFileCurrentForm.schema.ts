import { t } from '@nodifi/i18n';
import z from 'zod';
import { isValidACN } from '../utils';

export const EquifaxCompanyFileCurrentFormSchema = z.object({
  acn: z
    .string()
    .min(9, { message: t('maskedNumber.acn', { ns: 'fields' }) })
    .or(z.literal(''))
    .refine((val) => isValidACN(val), {
      message: t('common.invalidFormat', { ns: 'fields', field: 'ACN' }),
    }),
});

export type EquifaxCompanyFileCurrentFormSchemaType = z.infer<typeof EquifaxCompanyFileCurrentFormSchema>;
