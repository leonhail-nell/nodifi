import { addressFieldFormSchema } from '@/schemas';
import { EnumsCommercialLendingAnzsicDescription, EnumsTrustType, NodifiEnumKindsBusiness } from '@/types/enums';
import { dateInUtc } from '@/utils';
import { isPast } from 'date-fns';
import { t } from 'i18next';
import z from 'zod';

export const commercialEntityFormSchema = z
  .object({
    id: z.string(),
    entityType: z.nativeEnum(NodifiEnumKindsBusiness, { required_error: 'Entity type is required' }).or(z.null()),
    trustType: z.nativeEnum(EnumsTrustType).nullable().optional(),
    abn: z
      .string()
      .min(11, { message: t('maskedNumber.abn', { ns: 'fields' }) })
      .or(z.literal('')),
    acn: z
      .string()
      .min(9, { message: t('maskedNumber.acn', { ns: 'fields' }) })
      .or(z.literal('')),
    legalEntityName: z.string(),
    businessName: z.string(),
    industry: z.nativeEnum(EnumsCommercialLendingAnzsicDescription).or(z.null()),
    address: addressFieldFormSchema.partial(),
    website: z.string(),
    abnRegistrationDate: z
      .date()
      .refine((value) => (value ? isPast(value) : true), { message: t('date.past', { ns: 'fields' }) })
      .or(z.null())
      .transform(dateInUtc),
    gstRegistrationDate: z
      .date()
      .refine((value) => (value ? isPast(value) : true), { message: t('date.past', { ns: 'fields' }) })
      .or(z.null())
      .transform(dateInUtc),
    businessNotes: z.string(),
    purpose: z.string().optional(),
    selectExisting: z.boolean(),
    financialScorecardId: z.string().optional(),
  })
  .superRefine(({ entityType, trustType }, ctx) => {
    if (entityType === NodifiEnumKindsBusiness.Trust && !trustType) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('common.required', { ns: 'fields', field: 'Trust type' }),
        path: ['trustType'],
      });
    }
  });

export type CommercialEntitySchemaType = z.infer<typeof commercialEntityFormSchema>;
