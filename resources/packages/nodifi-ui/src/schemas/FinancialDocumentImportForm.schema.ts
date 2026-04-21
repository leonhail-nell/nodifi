import {
  CalculatorsEnumsFinancialScorecardImportCategory,
  CalculatorsFinancialScorecardsEnumsDataType,
} from '@nodifi/types';
import { z } from 'zod';

const categorySchema = z.object({
  title: z.string(),
  get categories() {
    return z.array(categorySchema).nullable();
  },
  values: z.array(
    z.object({
      id: z.string(),
      title: z.string(),
      value: z.number(),
      scorecardCategory: z.enum(CalculatorsEnumsFinancialScorecardImportCategory).nullable(),
    })
  ),
});

export const financialDocumentImportFormSchema = z.object({
  years: z.array(
    z.object({
      year: z.string(),
      mappedYear: z.string(),
      mappedDataType: z.enum(CalculatorsFinancialScorecardsEnumsDataType),
      mappedNumberOfMonths: z.string(),
      categories: z.array(categorySchema),
    })
  ),
});

export type FinancialDocumentImportFormSchemaType = z.infer<typeof financialDocumentImportFormSchema>;
