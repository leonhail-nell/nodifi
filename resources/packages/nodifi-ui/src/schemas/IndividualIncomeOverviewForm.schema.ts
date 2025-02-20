import { NodifiEnumValuesEmploymentJobStatus } from '@/types/enums';
import { dateInUtc, isNonFutureDate, isNull } from '@/utils';
import { isBefore } from 'date-fns';
import { t } from 'i18next';
import z from 'zod';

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
