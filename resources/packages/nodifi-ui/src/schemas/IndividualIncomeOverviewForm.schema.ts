import { t } from '@nodifi/i18n';
import { NodifiEnumValuesEmploymentJobStatus } from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import { isBefore } from 'date-fns';
import z from 'zod';
import { isNonFutureDate, isNull } from '../utils';

export const individualIncomeOverviewFormSchema = z.object({
  individualIncome: z
    .object({
      startDate: z
        .date()
        .nullable()
        .refine((date) => (isNull(date) ? true : isNonFutureDate(date)), {
          message: t('date.past', { ns: 'fields', date: 'Start date' }),
        })
        .transform(dateInUtc),
      endDate: z.date().nullable().transform(dateInUtc),
      onProbation: z.boolean().nullable().optional(),
      employmentStatus: z.nativeEnum(NodifiEnumValuesEmploymentJobStatus).nullable(),
      jobTitle: z.string(),
    })
    .superRefine(({ startDate, endDate }, ctx) => {
      if (startDate && endDate && isBefore(endDate, startDate)) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: t('date.after', { ns: 'fields', date: 'Start date' }),
          path: ['endDate'],
        });
      }
    }),
});

export type IndividualIncomeOverviewFormSchemaType = z.infer<typeof individualIncomeOverviewFormSchema>;
