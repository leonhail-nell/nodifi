import { isValidAustralianPhoneNumber } from '@/utils';
import { t } from 'i18next';
import z from 'zod';
import { commercialEntityFormSchema } from '../../../components/Blocks/CommercialLending/Enquiry/CommercialEntity/CommercialEntityForm.schema';
import { lendersBankingSchema } from '../../../components/Blocks/CommercialLending/Enquiry/LendersBanking/LendersBanking.schema';
import { questionnaireBlockSchema } from '../../../components/Blocks/CommercialLending/Enquiry/QuestionnaireBlock/QuestionnaireBlock.schema';

export const enquirySchema = z.object({
  keyContacts: z.array(
    z.object({
      id: z.string().optional(),
      fullName: z.string(),
      contactNumber: z
        .string()
        .refine(isValidAustralianPhoneNumber, { message: t('string.phoneNumber', { ns: 'fields' }) })
        .or(z.literal('')),
      email: z.string().email().or(z.literal('')),
      role: z.string(),
    })
  ),
  activeBorrower: commercialEntityFormSchema,
  lendersBanking: lendersBankingSchema.optional(),
  questionBlock: questionnaireBlockSchema.optional(),
});

export type EnquiryFormSchemaType = z.infer<typeof enquirySchema>;
