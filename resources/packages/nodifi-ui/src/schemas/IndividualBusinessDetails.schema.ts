import { t } from '@nodifi/i18n';
import { EnumsCommercialLendingAnzsicDescription } from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import { isPast } from 'date-fns';
import z from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const individualBusinessDetailsSchema = z
  .object({
    abn: z
      .string()
      .min(11, { error: t('maskedNumber.abn', { ns: 'fields' }) })
      .or(z.literal('')),
    abnRegistrationDate: z
      .date()
      .refine((value) => (value ? isPast(value) : true), { error: t('date.past', { ns: 'fields' }) })
      .or(z.null())
      .transform(dateInUtc),
    isGstRegistered: z.boolean(),
    gstRegistrationDate: z
      .date()
      .refine((value) => (value ? isPast(value) : true), { error: t('date.past', { ns: 'fields' }) })
      .or(z.null())
      .transform(dateInUtc),
    anzsicCode: z.enum(EnumsCommercialLendingAnzsicDescription).or(z.null()),
    address: addressFieldFormSchema.partial().or(z.null()),
  })
  .refine(
    (data) => {
      if (data.isGstRegistered && !data.gstRegistrationDate) {
        return false;
      }
      return true;
    },
    {
      error: 'GST registration date is required when GST is registered',
      path: ['gstRegistrationDate'],
    }
  );

export type IndividualBusinessDetailsSchemaType = z.infer<typeof individualBusinessDetailsSchema>;
