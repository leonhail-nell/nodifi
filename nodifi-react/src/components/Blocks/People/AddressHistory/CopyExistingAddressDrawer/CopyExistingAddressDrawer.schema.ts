import { isBefore } from 'date-fns';
import { t } from 'i18next';
import { z } from 'zod';
import { addressFieldFormSchema } from '../../../../Forms/AddressField/AddressField.schema';

export const copyExistingAddressDrawerSchema = z
  .object({
    type: z.string().or(z.null()),
    situation: z.string().or(z.null()),
    address: addressFieldFormSchema,
    startDate: z.date().or(z.null()),
    endDate: z.date().or(z.null()),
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

export type CopyExistingAddressDrawerSchemaType = z.infer<typeof copyExistingAddressDrawerSchema>;
