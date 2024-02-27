import { commercialEntityFormSchema } from '../../../components/Blocks/CommercialLending/Enquiry/CommercialEntity/CommercialEntityForm.schema';
import { lendersBankingSchema } from '../../../components/Blocks/CommercialLending/Enquiry/LendersBanking/LendersBanking.schema';
import { personalDetailsFormSchema } from '../../../components/Blocks/CommercialLending/Enquiry/PersonalDetails/PersonalDetailsForm.schema';
import { questionnaireBlockSchema } from '../../../components/Blocks/CommercialLending/Enquiry/QuestionnaireBlock/QuestionnaireBlock.schema';

import z from 'zod';

export const enquirySchema = z.object({
  activeBorrower: commercialEntityFormSchema,
  lendersBanking: lendersBankingSchema.optional(),
  personalDetails: personalDetailsFormSchema.optional(),
  questionBlock: questionnaireBlockSchema.optional(),
});

export type EnquiryFormSchemaType = z.infer<typeof enquirySchema>;
