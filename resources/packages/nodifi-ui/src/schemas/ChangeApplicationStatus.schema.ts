import { t } from '@nodifi/i18n';
import { NodifiEnumValuesApplicationStage, NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import z from 'zod';

export const changeApplicationStatusSchema = z.object({
  status: z.nativeEnum(NodifiEnumValuesApplicationStatus, {
    message: t('common.required', { ns: 'fields', field: 'Status' }),
  }),
  stage: z.nativeEnum(NodifiEnumValuesApplicationStage, {
    message: t('common.required', { ns: 'fields', field: 'Stage' }),
  }),
});

export type ChangeApplicationStatusSchemaType = z.infer<typeof changeApplicationStatusSchema>;
