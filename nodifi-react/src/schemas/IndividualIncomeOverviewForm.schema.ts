import { NodifiEnumValuesEmploymentJobStatus } from '@/types/enums';
import { isBefore, isFuture } from 'date-fns';
import { t } from 'i18next';
import z from 'zod';

export const individualIncomeOverviewFormSchema = z.object({
  individualIncome: z
    .object({
      startDate: z
        .date()
        .nullable()
        .refine((date) => date && isFuture(date), { message: t('date.future', { ns: 'fields', date: 'Start date' }) }),
      endDate: z.date().nullable(),
      onProbation: z.boolean().nullable(),
      employmentStatus: z
        .enum([
          NodifiEnumValuesEmploymentJobStatus.FullTime,
          NodifiEnumValuesEmploymentJobStatus.PartTime,
          NodifiEnumValuesEmploymentJobStatus.Casual,
          NodifiEnumValuesEmploymentJobStatus.Contract,
        ])
        .nullable(),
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
