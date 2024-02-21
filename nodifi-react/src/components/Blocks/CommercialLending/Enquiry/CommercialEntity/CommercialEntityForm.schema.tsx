import { NodifiBrokerBibleEnumsIndustry, NodifiEnumKindsBusiness } from '@/types/enums';
import { isValidABN, isValidACN } from '@/utils';
import { isPast } from 'date-fns';
import { t } from 'i18next';
import z from 'zod';
import { addressFieldFormSchema } from '../../../../Forms/AddressField/AddressField.schema';

export const commercialEntityFormSchema = z.object({
  id: z.string(),
  entityType: z.nativeEnum(NodifiEnumKindsBusiness, { required_error: 'Entity type is required' }),
  abn: z
    .string()
    .refine((value) => (value ? isValidABN(value) : true), { message: t('maskedNumber.abn', { ns: 'fields' }) }),
  acn: z
    .string()
    .refine((value) => (value ? isValidACN(value) : true), { message: t('maskedNumber.acn', { ns: 'fields' }) }),
  legalEntityName: z.string(),
  businessName: z.string(),
  industry: z.nativeEnum(NodifiBrokerBibleEnumsIndustry).nullable(),
  address: addressFieldFormSchema,
  website: z
    .string()
    .url(t('string.url', { ns: 'fields' }))
    .or(z.literal('')),
  abnRegistrationDate: z
    .date()
    .refine((value) => (value ? isPast(value) : true), { message: t('date.past', { ns: 'fields' }) })
    .or(z.null()),
  gstRegistrationDate: z
    .date()
    .refine((value) => (value ? isPast(value) : true), { message: t('date.past', { ns: 'fields' }) })
    .or(z.null()),
  businessNotes: z.string(),
});

export type CommercialEntitySchemaType = z.infer<typeof commercialEntityFormSchema>;
