import { t } from 'i18next';
import z from 'zod';

export const bidDocumentEditorFormSchema = z.object({
  bidDocumentEditorForm: z.object({
    cost: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Cost' }) }),
    customerStatedPriorities: z
      .string()
      .min(1, { message: t('common.required', { ns: 'fields', field: 'Customer Stated Priorities' }) }),
    customerStatedNeedsAndObjectives: z
      .string()
      .min(1, { message: t('common.required', { ns: 'fields', field: 'Customer Stated Needs And Objectives' }) }),
    customerPersonalCircumstances: z
      .string()
      .min(1, { message: t('common.required', { ns: 'fields', field: 'Customer Personal Circumstances' }) }),
    otherRationalOrComments: z
      .string()
      .min(1, { message: t('common.required', { ns: 'fields', field: 'Other Rational Or Comments' }) }),
    isClientFit: z.boolean(),
    recommendationForTheProductToTheClient: z
      .string()
      .min(1, { message: t('common.required', { ns: 'fields', field: 'Recommendation' }) }),
    clientReasonToMeetTheTargetMarket: z
      .string()
      .min(1, { message: t('common.required', { ns: 'fields', field: 'Client Reason' }) }),
    secondaryLenderReason: z
      .string()
      .min(1, { message: t('common.required', { ns: 'fields', field: 'Secondary Lender Reason' }) }),
  }),
});

export type BidDocumentEditorFormSchemaType = z.infer<typeof bidDocumentEditorFormSchema>;
