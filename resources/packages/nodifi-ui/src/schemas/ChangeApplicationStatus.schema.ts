import { t } from '@nodifi/i18n';
import { NodifiEnumValuesApplicationStage, NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import z from 'zod';

export const changeApplicationStatusSchema = z
  .object({
    status: z.nativeEnum(NodifiEnumValuesApplicationStatus, {
      error: t('common.required', { ns: 'fields', field: 'Status' }),
    }),
    stage: z.nativeEnum(NodifiEnumValuesApplicationStage, {
      error: t('common.required', { ns: 'fields', field: 'Stage' }),
    }),
    settlementDate: z.date().nullable(),
  })
  .superRefine((data, ctx) => {
    if (
      data.status === NodifiEnumValuesApplicationStatus.ClosedWon &&
      data.stage === NodifiEnumValuesApplicationStage.ClosedWon
    ) {
      if (!data.settlementDate) {
        ctx.addIssue({
          code: 'custom',
          message: t('string.required', { ns: 'fields' }),
          path: ['settlementDate'],
        });
      }
    }
  });

export type ChangeApplicationStatusSchemaType = z.infer<typeof changeApplicationStatusSchema>;
