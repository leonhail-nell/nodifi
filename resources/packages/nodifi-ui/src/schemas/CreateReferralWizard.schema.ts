import z from 'zod';
import { createReferralFormSchema } from './CreateReferralForm.schema';
import { createReferralFormSummarySchema } from './CreateReferralFormSummary.schema';

export const createReferralWizardSchema = z.object({
  createReferralForm: createReferralFormSchema,
  createReferralFormSummary: createReferralFormSummarySchema,
});

export type CreateReferralWizardSchemaType = z.infer<typeof createReferralWizardSchema>;
