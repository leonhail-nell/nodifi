import { t } from '@nodifi/i18n';
import { EnumsTrustType, NodifiEnumKindsBusiness } from '@nodifi/types';
import { isValidAustralianPhoneNumber } from '@nodifi/utils';
import { z } from 'zod';

export const getApplicableEntitySchema = z.object({
  firstName: z.string().optional().nullable(),
  lastName: z.string().optional().nullable(),
  phone: z
    .string()
    .refine(isValidAustralianPhoneNumber, { error: 'Invalid phone number' })
    .or(z.literal(''))
    .optional()
    .nullable(),
  email: z.email().or(z.literal('')).optional().nullable(),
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
  entityType: z.enum(NodifiEnumKindsBusiness).optional().nullable(),
  trustType: z.enum(EnumsTrustType).optional().nullable(),
  entityName: z.string().optional().nullable(),
  purpose: z.string().optional().nullable(),
  partKind: z.string().optional().nullable(),
});

export type GetApplicableEntitySchemaType = z.infer<typeof getApplicableEntitySchema>;
