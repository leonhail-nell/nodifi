import { t } from '@nodifi/i18n';
import { NodifiEnumValuesApplicationStage, NodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import z from 'zod';
import { isNonFutureDate } from '../utils';

export const changeApplicationStatusSchema = z
  .object({
    status: z.nativeEnum(NodifiEnumValuesApplicationStatus, {
      message: t('common.required', { ns: 'fields', field: 'Status' }),
    }),
    stage: z.nativeEnum(NodifiEnumValuesApplicationStage, {
      message: t('common.required', { ns: 'fields', field: 'Stage' }),
    }),
    settlementDate: z
      .date()
      .refine(isNonFutureDate, { message: 'Settlement Date cannot be in the future' })
      .nullable()
      .transform(dateInUtc),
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
