import { isValidAustralianPhoneNumber } from '@/utils';
import { t } from 'i18next';
import z from 'zod';

export const marketplaceEditProfileSchema = z.object({
  contactPhone: z
    .string()
    .refine(isValidAustralianPhoneNumber, { message: t('string.mobileNumber', { ns: 'fields' }) })
    .or(z.literal('')),
  contactEmail: z.string().email().or(z.literal('')),
  companyBackground: z.string(),
});

export type MarketplaceEditProfileSchemaType = z.infer<typeof marketplaceEditProfileSchema>;
