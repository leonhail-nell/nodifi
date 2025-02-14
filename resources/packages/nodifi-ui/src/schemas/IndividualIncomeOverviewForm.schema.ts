import { NodifiEnumValuesEmploymentJobStatus } from '@/types/enums';
import { dateInUtc, isNonFutureDate, isNull } from '@/utils';
import { differenceInMonths, isBefore } from 'date-fns';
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
    .superRefine(({ startDate, endDate, onProbation, employmentStatus }, ctx) => {
      const isSelfEmployed =
        employmentStatus === NodifiEnumValuesEmploymentJobStatus.SelfEmployedOther ||
        employmentStatus === NodifiEnumValuesEmploymentJobStatus.SelfEmployedSoleTrader ||
        employmentStatus === NodifiEnumValuesEmploymentJobStatus.SelfEmployedCompany;

      if (startDate && endDate && isBefore(endDate, startDate)) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: t('date.after', { ns: 'fields', date: 'Start date' }),
          path: ['endDate'],
        });
      }

      if (startDate && differenceInMonths(new Date(), startDate) <= 6 && onProbation === null && !isSelfEmployed) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'On probation is required',
          path: ['onProbation'],
        });
      }
    }),
});

export type IndividualIncomeOverviewFormSchemaType = z.infer<typeof individualIncomeOverviewFormSchema>;
