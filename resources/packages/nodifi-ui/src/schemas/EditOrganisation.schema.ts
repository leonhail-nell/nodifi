import { t } from '@nodifi/i18n';
import {
  CrmEnumsIntroducerAgreementType,
  CrmEnumsIntroducerCategory,
  EnumsTrustType,
  NodifiEnumKindsBusiness,
} from '@nodifi/types';
import { dateInUtc, isValidAustralianPhoneNumber } from '@nodifi/utils';
import { isPast } from 'date-fns';
import { z } from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const editOrganisationSchema = z
  .object({
    duplicatesChecked: z.boolean().optional(),
    entityType: z.nativeEnum(NodifiEnumKindsBusiness),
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
    legalName: z.string(),
    businessName: z.string().optional(),
    primaryBusinessLocation: addressFieldFormSchema.nullable(),
    website: z.string().optional().nullable(),
    abnRegistrationDate: z
      .date()
      .refine((value) => (value ? isPast(value) : true), { error: t('date.past', { ns: 'fields' }) })
      .or(z.null())
      .transform(dateInUtc),
    gstRegistrationDate: z
      .date()
      .refine((value) => (value ? isPast(value) : true), { error: t('date.past', { ns: 'fields' }) })
      .or(z.null())
      .transform(dateInUtc),
    phone: z
      .string()
      .refine(isValidAustralianPhoneNumber, { error: 'Invalid phone number' })
      .or(z.literal(''))
      .optional()
      .nullable(),
    businessBackground: z.string().optional().nullable(),
    introducerAgreementType: z.nativeEnum(CrmEnumsIntroducerAgreementType).optional().nullable(),
    introducerCategory: z.nativeEnum(CrmEnumsIntroducerCategory).optional().nullable(),
    introducerOtherCategory: z.string().optional().nullable(),
    introducerPrimaryEmail: z.string().email().or(z.literal('')).optional().nullable(),
    introducerSecondaryEmail: z.string().email().or(z.literal('')).optional().nullable(),
    introducerBankAccountName: z.string().optional().nullable(),
    introducerBankAccountBsb: z.string().optional().nullable(),
    introducerBankAccountNumber: z.string().optional().nullable(),
  })
  .superRefine((data, ctx) => {
    if (data.introducerCategory === CrmEnumsIntroducerCategory.Other && !data.introducerOtherCategory) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['introducerOtherCategory'],
        message: t('common.required', { ns: 'fields', field: 'Other Category' }),
      });
    }
    if (data.introducerAgreementType !== CrmEnumsIntroducerAgreementType.None && !data.introducerCategory) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['introducerCategory'],
        message: t('common.required', { ns: 'fields', field: 'Introducer Category' }),
      });
    }
    if (data.entityType === NodifiEnumKindsBusiness.Trust && !data.trustType) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['trustType'],
        message: t('common.required', { ns: 'fields', field: 'Trust Type' }),
      });
    }
  });

export type EditOrganisationSchemaType = z.infer<typeof editOrganisationSchema>;
