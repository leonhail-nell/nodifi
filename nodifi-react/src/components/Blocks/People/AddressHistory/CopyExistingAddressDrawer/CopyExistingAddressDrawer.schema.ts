import { isBefore } from 'date-fns';
import { t } from 'i18next';
import { z } from 'zod';

export const copyExistingAddressDrawerSchema = z
  .object({
    type: z.string().or(z.null()),
    situation: z.string().or(z.null()),
    address: z.object({
      streetNumber: z.string(),
      streetName: z.string(),
      streetType: z.string(),
      suburb: z.string(),
      postcode: z.string(),
      state: z.string(),
      fullAddress: z.string(),
      placeId: z.string(),
    }),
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
