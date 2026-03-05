import { t } from '@nodifi/i18n';
import { EnumsTrustType, NodifiEnumKindsBusiness } from '@nodifi/types';
import { z } from 'zod';

export const createOrganizationSchema = z
  .object({
    entityType: z.nativeEnum(NodifiEnumKindsBusiness, {
      error: t('common.required', { ns: 'fields', field: 'Entity Type' }),
    }),
    trustType: z.nativeEnum(EnumsTrustType).optional().nullable(),
    abn: z
      .string()
      .min(11, { error: t('maskedNumber.abn', { ns: 'fields' }) })
      .or(z.literal(''))
      .optional(),
    acn: z
      .string()
      .min(9, { error: t('maskedNumber.acn', { ns: 'fields' }) })
      .or(z.literal(''))
      .optional(),
    legalName: z.string().min(1, 'Legal entity name is required'),
    businessName: z.string().optional(),
    duplicatesChecked: z.boolean().optional(),
  })
  .superRefine(({ entityType, trustType }, ctx) => {
    if (!!entityType && entityType === NodifiEnumKindsBusiness.Trust && !trustType) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['trustType'],
        message: t('common.required', { ns: 'fields', field: 'Trust Type' }),
      });
    }
  });

export type CreateOrganizationSchemaType = z.infer<typeof createOrganizationSchema>;
