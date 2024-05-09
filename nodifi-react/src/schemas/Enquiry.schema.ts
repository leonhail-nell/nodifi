import z from 'zod';
import { lendersBankingSchema } from './LendersBanking.schema';
import { questionnaireBlockSchema } from './QuestionnaireBlock.schema';

export const enquirySchema = z.object({
  lendersBanking: lendersBankingSchema?.optional(),
  questionBlock: questionnaireBlockSchema?.optional(),
});

export type EnquiryFormSchemaType = z.infer<typeof enquirySchema>;
