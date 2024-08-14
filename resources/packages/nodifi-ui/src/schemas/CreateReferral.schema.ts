import z from 'zod';
import { createReferralFormSchema } from './CreateReferralForm.schema';
import { createReferringPartnerFormSchema } from './CreateReferringPartnerForm.schema';

export const createReferralSchema = z.object({
  createReferringPartnerForm: createReferringPartnerFormSchema,
  createReferralForm: createReferralFormSchema,
});

export type CreateReferralSchemaType = z.infer<typeof createReferralSchema>;
