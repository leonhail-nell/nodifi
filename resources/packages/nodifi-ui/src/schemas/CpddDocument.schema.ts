import { t } from 'i18next';
import z from 'zod';

export const cpddDocumentSchema = z.object({
  cpddDocumentEditorForm: z.object({
    recommendationReason: z
      .string()
      .min(1, { message: t('common.required', { ns: 'fields', field: 'Recommendation Reason' }) }),
  }),
});

export type CpddDocumentSchemaType = z.infer<typeof cpddDocumentSchema>;
