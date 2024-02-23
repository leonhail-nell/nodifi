import { EnumsApplicationsBankruptcyClaimed, NodifiEnumValuesCreditStatus } from '@/types/enums';
import { isAfter, isPast } from 'date-fns';
import { t } from 'i18next';
import z from 'zod';

export const creditInformationSchema = z
  .object({
    comprehensiveCreditScore: z.string(),
    oneScore: z.string(),
    negativeDataScore: z.string(),
    oneToOneScore: z.string(),
    creditDefault: z
      .union([
        z.literal(NodifiEnumValuesCreditStatus.NoInfringements),
        z.literal(NodifiEnumValuesCreditStatus.PaidInfringements),
        z.literal(NodifiEnumValuesCreditStatus.UnpaidInfringements),
      ])
      .or(z.undefined()),
    bankruptcyClaimed: z
      .union([
        z.literal(EnumsApplicationsBankruptcyClaimed.Current),
        z.literal(EnumsApplicationsBankruptcyClaimed.Discharged),
        z.literal(EnumsApplicationsBankruptcyClaimed.Never),
      ])
      .or(z.undefined()),
    bankruptcyPart9: z.boolean().or(z.undefined()),
    bankruptcyDeclaredDate: z
      .date()
      .refine((value) => (value ? isPast(value) : true), { message: t('date.past', { ns: 'fields' }) })
      .or(z.null()),
    bankruptcyDischargedDate: z.date().or(z.null()),
  })
  .superRefine(({ bankruptcyDischargedDate, bankruptcyDeclaredDate }, ctx) => {
    if (
      bankruptcyDischargedDate &&
      bankruptcyDeclaredDate &&
      isAfter(bankruptcyDischargedDate, bankruptcyDeclaredDate)
    ) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['bankruptcyDischargedDate'],
        message: t('date.after', { ns: 'fields', date: 'Bankruptcy declared date' }),
      });
    }
  });

export type CreditInformationSchemaType = z.infer<typeof creditInformationSchema>;
