import z from 'zod';
import { lendersBankingSchema } from '../../../components/Blocks/CommercialLending/Enquiry/LendersBanking/LendersBanking.schema';
import { questionnaireBlockSchema } from '../../../components/Blocks/CommercialLending/Enquiry/QuestionnaireBlock/QuestionnaireBlock.schema';
export const enquirySchema = z.object({
  lendersBanking: lendersBankingSchema.optional(),
  questionBlock: questionnaireBlockSchema.optional(),
});

export type EnquiryFormSchemaType = z.infer<typeof enquirySchema>;
