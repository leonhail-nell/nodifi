import { createReferralFormSchema, createReferralFormSummarySchema } from '@/schemas';
import z from 'zod';

export const createReferralWizardSchema = z.object({
  createReferralForm: createReferralFormSchema,
  createReferralFormSummary: createReferralFormSummarySchema,
});

export type CreateReferralWizardSchemaType = z.infer<typeof createReferralWizardSchema>;
