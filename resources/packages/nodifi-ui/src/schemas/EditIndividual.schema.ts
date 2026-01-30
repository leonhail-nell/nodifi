import { t } from '@nodifi/i18n';
import { CrmEnumsIntroducerAgreementType, CrmEnumsIntroducerCategory } from '@nodifi/types';
import { dateInUtc, isNull, isOver18, isValidAustralianPhoneNumber } from '@nodifi/utils';
import { isPast } from 'date-fns';
import { z } from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const editIndividualSchema = z
  .object({
    firstName: z.string().min(1, t('common.required', { ns: 'fields', field: 'First Name' })),
    middleName: z.string().optional().nullable(),
    lastName: z.string().min(1, t('common.required', { ns: 'fields', field: 'Last Name' })),
    preferredName: z.string().optional().nullable(),
    phone: z
      .string()
      .refine(isValidAustralianPhoneNumber, { error: 'Invalid phone number' })
      .or(z.literal(''))
      .optional()
      .nullable(),
    email: z.string().email().or(z.literal('')).optional().nullable(),
    dateOfBirth: z
      .date()
      .nullable()
      .transform(dateInUtc)
      .refine((v) => (isNull(v) ? true : isOver18(v)), {
        error: t('date.over18', { ns: 'fields' }),
      }),
    isSoleTrader: z.boolean(),
    residentialAddress: addressFieldFormSchema.nullable(),
    postalAddress: addressFieldFormSchema.nullable(),
    abn: z
      .string()
      .min(11, { error: t('maskedNumber.abn', { ns: 'fields' }) })
      .or(z.literal(''))
      .optional()
      .nullable(),
    primaryBusinessLocation: addressFieldFormSchema.nullable(),
    legalEntityName: z.string().optional().nullable(),
    businessName: z.string().optional().nullable(),
    website: z.string().or(z.literal('')).optional().nullable(),
    abnRegistrationDate: z
      .date()
      .refine((value) => (value ? isPast(value) : true), { error: t('date.past', { ns: 'fields' }) })
      .or(z.null())
      .transform(dateInUtc)
      .optional()
      .nullable(),
    gstRegistrationDate: z
      .date()
      .refine((value) => (value ? isPast(value) : true), { error: t('date.past', { ns: 'fields' }) })
      .or(z.null())
      .transform(dateInUtc)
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
  });

export type EditIndividualSchemaType = z.infer<typeof editIndividualSchema>;
