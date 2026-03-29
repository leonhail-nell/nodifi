import { t } from '@nodifi/i18n';
import {
  EnumsApplicationsClosedReason,
  NodifiEnumValuesApplicationStage,
  NodifiEnumValuesApplicationStatus,
  TypeOfNodifiEnumValuesApplicationStage,
} from '@nodifi/types';
import { isNonFutureDate } from '@nodifi/utils';
import z from 'zod';

const submittedStages: TypeOfNodifiEnumValuesApplicationStage[] = [
  NodifiEnumValuesApplicationStage.SubmittedToLender,
  NodifiEnumValuesApplicationStage.ReferredByLender,
  NodifiEnumValuesApplicationStage.DeferredByLender,
];

const approvedStages: TypeOfNodifiEnumValuesApplicationStage[] = [
  NodifiEnumValuesApplicationStage.ApprovedWithConditions,
  NodifiEnumValuesApplicationStage.TaxInvoiceRequested,
  NodifiEnumValuesApplicationStage.InsuranceOfferingSent,
  NodifiEnumValuesApplicationStage.FinalModificationsRFS,
  NodifiEnumValuesApplicationStage.FinalModificationsWOAA,
  NodifiEnumValuesApplicationStage.FinalModificationsApproved,
  NodifiEnumValuesApplicationStage.WithSourcingAgent,
];

export const changeApplicationStatusSchema = z
  .object({
    status: z.nativeEnum(NodifiEnumValuesApplicationStatus, {
      error: t('common.required', { ns: 'fields', field: 'Status' }),
    }),
    stage: z.nativeEnum(NodifiEnumValuesApplicationStage, {
      error: t('common.required', { ns: 'fields', field: 'Stage' }),
    }),
    submittedDate: z.date().refine(isNonFutureDate, { error: 'Submitted Date cannot be in the future' }).nullable(),
    approvedDate: z.date().refine(isNonFutureDate, { error: 'Approved Date cannot be in the future' }).nullable(),
    settlementDate: z.date().refine(isNonFutureDate, { error: 'Settlement Date cannot be in the future' }).nullable(),
    closedDate: z.date().refine(isNonFutureDate, { error: 'Closed Date cannot be in the future' }).nullable(),
    closedReason: z.enum(EnumsApplicationsClosedReason).nullable(),
  })
  .superRefine((data, ctx) => {
    if (data.status === NodifiEnumValuesApplicationStatus.Submitted && submittedStages.includes(data.stage)) {
      if (!data.submittedDate) {
        ctx.addIssue({
          code: 'custom',
          message: t('string.required', { ns: 'fields' }),
          path: ['submittedDate'],
        });
      }
    }

    if (data.status === NodifiEnumValuesApplicationStatus.Approved && approvedStages.includes(data.stage)) {
      if (!data.approvedDate) {
        ctx.addIssue({
          code: 'custom',
          message: t('string.required', { ns: 'fields' }),
          path: ['approvedDate'],
        });
      }
    }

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
