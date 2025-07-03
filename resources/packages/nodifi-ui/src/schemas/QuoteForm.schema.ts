import { EnumsApplicationsProductType } from '@nodifi/types';
import { z } from 'zod';
import { applicantSituationFormSchema } from './ApplicantSituationForm.schema';
import { applicantSituationFormCommercialSchema } from './ApplicantSituationFormCommercial.schema';
import { assetInformationFormSchema } from './AssetInformationForm.schema';
import { loanRequirementsCommercialFormSchema, loanRequirementsFormSchema } from './LoanRequirementsForm.schema';
import { quoteCustomisationCommercialFormSchema, quoteCustomisationFormSchema } from './QuoteCustomisationForm.schema';

const consumerLoanSchema = z.object({
  type: z.literal(EnumsApplicationsProductType.ConsumerLoan),
  id: z.string().optional(),
  template: z.boolean().optional(),
  results: z.any(),
  templateDetails: z.object({
    name: z.string().min(1, { message: 'Name is required' }),
    description: z.string(),
  }),
  assetInformation: assetInformationFormSchema,
  loanRequirements: loanRequirementsFormSchema,
  applicantSituation: applicantSituationFormSchema,
  quoteCustomisation: quoteCustomisationFormSchema,
});

const chattelMortgageSchema = z.object({
  type: z.literal(EnumsApplicationsProductType.ChattelMortgageSSA),
  id: z.string().optional(),
  template: z.boolean().optional(),
  results: z.any(),
  templateDetails: z.object({
    name: z.string().min(1, { message: 'Name is required' }),
    description: z.string(),
  }),
  assetInformation: assetInformationFormSchema,
  loanRequirements: loanRequirementsCommercialFormSchema,
  applicantSituationCommercial: applicantSituationFormCommercialSchema,
  quoteCustomisation: quoteCustomisationCommercialFormSchema,
});

export const quoteFormSchema = z.discriminatedUnion('type', [consumerLoanSchema, chattelMortgageSchema]);

export type ConsumerLoanSchemaType = z.infer<typeof consumerLoanSchema>;
export type ChattelMortgageSchemaType = z.infer<typeof chattelMortgageSchema>;
export type QuoteFormSchemaType = z.infer<typeof quoteFormSchema>;
