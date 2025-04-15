import { z } from 'zod';
import { QuoteType } from '../constants';
import { applicantSituationFormSchema } from './ApplicantSituationForm.schema';
import { applicantSituationFormCommercialSchema } from './ApplicantSituationFormCommercial.schema';
import { assetInformationFormSchema } from './AssetInformationForm.schema';
import { loanRequirementsCommercialFormSchema, loanRequirementsFormSchema } from './LoanRequirementsForm.schema';
import { quoteCustomisationCommercialFormSchema, quoteCustomisationFormSchema } from './QuoteCustomisationForm.schema';

export const quoteFormSchema = z.discriminatedUnion('type', [
  z.object({
    type: z.literal(QuoteType.personal),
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
  }),
  z.object({
    type: z.literal(QuoteType.business),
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
  }),
]);

export type QuoteFormSchemaType = z.infer<typeof quoteFormSchema>;
