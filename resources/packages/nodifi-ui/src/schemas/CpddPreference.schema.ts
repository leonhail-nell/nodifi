import { t } from 'i18next';
import { z } from 'zod';

export const cpddPreferenceSchema = z.object({
  recommendationReason: z.string().min(1, t('string.required', { ns: 'fields' })),
});

export type CpddPreferenceSchemaType = z.infer<typeof cpddPreferenceSchema>;
