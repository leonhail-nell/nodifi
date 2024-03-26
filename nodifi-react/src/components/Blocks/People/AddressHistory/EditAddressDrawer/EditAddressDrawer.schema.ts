import { removeNonNumeric } from '@/utils/common/removeNonNumeric';
import { isBefore } from 'date-fns';
import { t } from 'i18next';
import { z } from 'zod';
import { addressFieldFormSchema } from '../../../../Forms/AddressField/AddressField.schema';

export const editAddressDrawerSchema = z
  .object({
    type: z.string().or(z.null()),
    situation: z.string().or(z.null()),
    address: addressFieldFormSchema,
    startDate: z.date().or(z.null()),
    endDate: z.date().or(z.null()),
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
  .superRefine(({ startDate, endDate }, ctx) => {
    if (startDate && endDate && isBefore(endDate, startDate)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('date.after', { ns: 'fields', date: 'Start date' }),
        path: ['endDate'],
      });
    }
  });

export type EditAddressDrawerSchemaType = z.infer<typeof editAddressDrawerSchema>;
