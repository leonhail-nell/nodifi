import { t } from '@nodifi/i18n';
import { EnumsCommercialLendingAnzsicDescription, EnumsTrustType, NodifiEnumKindsBusiness } from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import { isPast } from 'date-fns';
import z from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const commercialEntityFormSchema = z.object({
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
});

export type CommercialEntitySchemaType = z.infer<typeof commercialEntityFormSchema>;
