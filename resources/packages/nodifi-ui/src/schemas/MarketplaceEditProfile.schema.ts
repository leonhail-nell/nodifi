import { t } from '@nodifi/i18n';
import { isValidAustralianPhoneNumber } from '@nodifi/utils';
import z from 'zod';

export const marketplaceEditProfileSchema = z.object({
  contactPhone: z
    .string()
    .refine(isValidAustralianPhoneNumber, { message: t('string.phone', { ns: 'fields' }) })
    .or(z.literal('')),
  contactEmail: z.string().email().or(z.literal('')),
  companyBackground: z.string(),
});

export type MarketplaceEditProfileSchemaType = z.infer<typeof marketplaceEditProfileSchema>;
