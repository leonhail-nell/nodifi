import { applicantSituationFormSchema } from '@/components/Quotes/ApplicantSituationForm/ApplicantSituationForm.schema';
import { applicantSituationFormCommercialSchema } from '@/components/Quotes/ApplicantSituationFormCommercial/ApplicantSituationFormCommercial.schema';
import { assetInformationFormSchema } from '@/components/Quotes/AssetInformationForm/AssetInformationForm.schema';
import {
  loanRequirementsCommercialFormSchema,
  loanRequirementsFormSchema,
} from '@/components/Quotes/LoanRequirementsForm/LoanRequirementsForm.schema';
import {
  quoteCustomisationCommercialFormSchema,
  quoteCustomisationFormSchema,
} from '@/components/Quotes/QuoteCustomisationForm/QuoteCustomisationForm.schema';

import { QuoteType } from '@/constants';
import { z } from 'zod';

export const quoteFormSchema = z.discriminatedUnion('type', [
  z.object({
    type: z.literal(QuoteType.personal),
    id: z.number().optional(),
    template: z.boolean().optional(),
    results: z.any(),
    templateDetails: z.object({
      name: z.string().min(1, { message: 'Name is required' }),
      description: z.string().min(1, { message: 'Description is required' }),
    }),
    assetInformation: assetInformationFormSchema,
    loanRequirements: loanRequirementsFormSchema,
    applicantSituation: applicantSituationFormSchema,
    quoteCustomisation: quoteCustomisationFormSchema,
  }),
  z.object({
    type: z.literal(QuoteType.business),
    id: z.number().optional(),
    template: z.boolean().optional(),
    results: z.any(),
    templateDetails: z.object({
      name: z.string().min(1, { message: 'Name is required' }),
      description: z.string().min(1, { message: 'Description is required' }),
    }),
    assetInformation: assetInformationFormSchema,
    loanRequirements: loanRequirementsCommercialFormSchema,
    applicantSituationCommercial: applicantSituationFormCommercialSchema,
    quoteCustomisation: quoteCustomisationCommercialFormSchema,
  }),
]);

export type QuoteFormSchemaType = z.infer<typeof quoteFormSchema>;
