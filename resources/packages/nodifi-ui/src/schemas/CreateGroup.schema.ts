import { t } from '@nodifi/i18n';
import { z } from 'zod';

export const createGroupSchema = z.object({
  name: z.string().min(1, t('common.required', { ns: 'fields', field: 'Name' })),
  groupSummary: z.string().optional(),
});

export type CreateGroupSchemaType = z.infer<typeof createGroupSchema>;
