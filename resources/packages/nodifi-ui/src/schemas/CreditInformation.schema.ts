import { t } from '@nodifi/i18n';
import { EnumsApplicationsBankruptcyClaimed, NodifiEnumValuesCreditStatus } from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import { isBefore, isPast } from 'date-fns';
import z from 'zod';
import { removeNonNumeric } from '../utils';

export const creditInformationSchema = z
  .object({
    comprehensiveCreditScore: z.string().transform(removeNonNumeric),
    oneScore: z.string().transform(removeNonNumeric),
    negativeDataScore: z.string().transform(removeNonNumeric),
    oneToOneScore: z.string().transform(removeNonNumeric),
    creditDefaults: z
      .union([
        z.literal(NodifiEnumValuesCreditStatus.NoInfringements),
        z.literal(NodifiEnumValuesCreditStatus.PaidInfringements),
        z.literal(NodifiEnumValuesCreditStatus.UnpaidInfringements),
      ])
      .nullable(),
    bankruptcyClaimed: z
      .union([
        z.literal(EnumsApplicationsBankruptcyClaimed.Current),
        z.literal(EnumsApplicationsBankruptcyClaimed.Discharged),
        z.literal(EnumsApplicationsBankruptcyClaimed.Never),
      ])
      .nullable(),
    bankruptcyPart9: z.boolean().nullable(),
    bankruptcyDeclaredDate: z
      .date()
      .refine((value) => (value ? isPast(value) : true), { message: t('date.past', { ns: 'fields' }) })
      .or(z.null())
      .transform(dateInUtc),
    bankruptcyDischargedDate: z.date().or(z.null()).transform(dateInUtc),
  })
  .superRefine(({ bankruptcyDischargedDate, bankruptcyDeclaredDate }, ctx) => {
    if (
      bankruptcyDischargedDate &&
      bankruptcyDeclaredDate &&
      isBefore(bankruptcyDischargedDate, bankruptcyDeclaredDate)
    ) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['bankruptcyDischargedDate'],
        message: t('date.after', { ns: 'fields', date: 'Bankruptcy declared date' }),
      });
    }
  });

export type CreditInformationSchemaType = z.infer<typeof creditInformationSchema>;
