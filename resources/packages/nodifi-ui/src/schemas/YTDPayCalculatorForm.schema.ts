import { CalculatorsYearToDateWagesEnumsFrequency, CalculatorsYearToDateWagesEnumsType } from '@nodifi/types';
import { getFinancialYearEnd, getFinancialYearStart } from '@nodifi/utils';
import { format, isWithinInterval } from 'date-fns';
import { isEmpty } from 'lodash';
import z from 'zod';

export const YTDPayCalculatorFormSchema = z
  .object({
    financialYearStart: z.string({
      required_error: 'Financial Year Start Required',
    }),
    isStartedPriorToFinancialYear: z.boolean().optional(),
    midYearStartDate: z.date().or(z.null()),
    paidToDate: z.date({
      required_error: 'Pay Period Ending Required',
    }),
    payFrequency: z.nativeEnum(CalculatorsYearToDateWagesEnumsFrequency, {
      required_error: 'Pay Frequency Required',
    }),
    income: z.string(),
    type: z.nativeEnum(CalculatorsYearToDateWagesEnumsType),
  })
  .superRefine((value, ctx) => {
    const financialYearStart = value.financialYearStart ? getFinancialYearStart(value.financialYearStart) : undefined;
    const financialYearEnd = value.financialYearStart ? getFinancialYearEnd(value.financialYearStart) : undefined;

    if (!value.isStartedPriorToFinancialYear && !value.midYearStartDate) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Start Date Required',
        path: ['midYearStartDate'],
      });
    }

    if (
      value.paidToDate &&
      financialYearStart &&
      financialYearEnd &&
      !isWithinInterval(value.paidToDate, {
        start: financialYearStart,
        end: financialYearEnd,
      })
    ) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: `Pay Period Ending must be from ${format(financialYearStart, 'dd/MM/yyyy')} to ${format(
          financialYearEnd,
          'dd/MM/yyyy'
        )}`,
        path: ['paidToDate'],
      });
    }

    if (isEmpty(value.income) || parseFloat(value.income) <= 0) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Income must be Greater than 0',
        path: ['income'],
      });
    }
  });

export type YTDPayCalculatorFormSchemaType = z.infer<typeof YTDPayCalculatorFormSchema>;
