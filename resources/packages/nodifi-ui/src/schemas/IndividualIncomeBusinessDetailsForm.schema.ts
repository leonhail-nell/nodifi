import { t } from '@nodifi/i18n';
import { dateInUtc } from '@nodifi/utils';
import z from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const individualIncomeBusinessDetailsFormSchema = z.object({
  individualIncomeBusinessDetails: z.object({
    businessName: z.string(),
    natureOfBusiness: z.string(),
    abn: z
      .string()
      .length(11, t('maskedNumber.abn', { ns: 'fields' }))
      .or(z.literal('')),
    gstRegistered: z.boolean().nullable(),
    gstDateRegistered: z.date().nullable().transform(dateInUtc),
    address: addressFieldFormSchema,
  }),
});

export type IndividualIncomeBusinessDetailsFormSchemaType = z.infer<typeof individualIncomeBusinessDetailsFormSchema>;
