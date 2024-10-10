import { t } from 'i18next';
import { z } from 'zod';

export const bidSecondaryPreferenceSchema = z.object({
  recommendationReason: z.string().min(1, t('string.required', { ns: 'fields' })),
});

export type BidSecondaryPreferenceSchemaType = z.infer<typeof bidSecondaryPreferenceSchema>;
