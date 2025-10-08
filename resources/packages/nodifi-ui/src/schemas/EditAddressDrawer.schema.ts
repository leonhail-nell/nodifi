import { t } from '@nodifi/i18n';
import { NodifiEnumValuesOccupancySituation } from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import { isBefore } from 'date-fns';
import { z } from 'zod';
import { removeNonNumeric } from '../utils';
import { addressFieldFormSchema } from './AddressField.schema';

export const editAddressDrawerSchema = z
  .object({
    type: z.string().or(z.null()),
    situation: z.string().or(z.null()),
    address: addressFieldFormSchema,
    startDate: z.date().or(z.null()).transform(dateInUtc),
    endDate: z.date().or(z.null()).transform(dateInUtc),
    expenseDetails: z.object({
      paymentAmount: z.string().transform(removeNonNumeric),
      paymentFrequency: z.string().or(z.null()),
    }),
    assetDetails: z.object({
      assetValue: z.string().transform(removeNonNumeric),
    }),
    liabilityDetails: z.object({
      financialInstitution: z.string().or(z.null()),
      otherInstitution: z.string(),
      amountOwing: z.string().transform(removeNonNumeric),
      amountFinanced: z.string().transform(removeNonNumeric),
    }),
  })
  .superRefine(({ startDate, endDate, type }, ctx) => {
    if (type === NodifiEnumValuesOccupancySituation.Previous && startDate && endDate && isBefore(endDate, startDate)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('date.after', { ns: 'fields', date: 'Start date' }),
        path: ['endDate'],
      });
    }
  });

export type EditAddressDrawerSchemaType = z.infer<typeof editAddressDrawerSchema>;
