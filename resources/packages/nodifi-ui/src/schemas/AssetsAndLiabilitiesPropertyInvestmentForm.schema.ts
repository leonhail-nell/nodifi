import { t } from '@nodifi/i18n';
import { NodifiEnumKindsBusiness, NodifiEnumKindsPerson } from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import { z } from 'zod';
import { isNonFutureDate, isNull } from '../utils';
import { addressFieldFormSchema } from './AddressField.schema';

export const assetsAndLiabilitiesPropertyInvestmentFormSchema = z.object({
  assignedTo: z.array(z.string()).min(1, { message: 'Assigned to is required' }),
  assignedToKind: z.union([z.literal(NodifiEnumKindsPerson.Person), z.literal(NodifiEnumKindsBusiness.Business)]),
  value: z.string(),
  address: addressFieldFormSchema.nullable(),
  liabilities: z.array(
    z.object({
      id: z.string().optional(),
      kind: z.string(),
      amountOwing: z.string(),
      amountFinanced: z.string(),
      financialInstitution: z.string().nullable(),
      otherInstitution: z.string(),
      toBePaidOut: z.boolean().nullable(),
      paymentAmount: z.string(),
      paymentFrequency: z.string().nullable(),
    })
  ),
  income: z
    .object({
      start: z
        .date()
        .nullable()
        .refine((date) => (isNull(date) ? true : isNonFutureDate(date)), {
          message: t('date.past', { ns: 'fields', date: 'Start date' }),
        })
        .transform(dateInUtc),
      amount: z.string(),
      frequency: z.string().nullable(),
      split: z.object({
        splitRentalIncome: z.boolean().nullable(),
        primary: z.object({
          percentage: z.string().nullable(),
          amount: z.string().nullable(),
        }),
      }),
    })
    .nullable(),
});

export type AssetsAndLiabilitiesPropertyInvestmentFormSchemaType = z.infer<
  typeof assetsAndLiabilitiesPropertyInvestmentFormSchema
>;
