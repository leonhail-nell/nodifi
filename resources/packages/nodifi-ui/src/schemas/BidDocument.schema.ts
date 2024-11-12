import { EnumsReferralHubsReferralHubFeeType } from '@/types/enums';
import { t } from 'i18next';
import z from 'zod';

export const bidDocumentEditorFormSchema = z
  .object({
    cost: z.string().min(1, t('string.required', { ns: 'fields' })),
    customerStatedPriorities: z.string().min(1, t('string.required', { ns: 'fields' })),
    customerStatedNeedsAndObjectives: z.string().min(1, t('string.required', { ns: 'fields' })),
    customerPersonalCircumstances: z.string().min(1, t('string.required', { ns: 'fields' })),
    otherRationaleOrComments: z.string().min(1, t('string.required', { ns: 'fields' })),
    meetsTargetMarketDetermination: z.boolean().nullable(),
    whyCustomerDoesNotMeetTargetMarket: z.string().optional(),
    payingReferralFees: z.boolean(),
    referralFeeEstimate: z.string().optional(),
    referralFeeMethod: z.nativeEnum(EnumsReferralHubsReferralHubFeeType),
    secondaryLenderReason: z.string().min(1, t('string.required', { ns: 'fields' })),
  })
  .superRefine((data, ctx) => {
    if (!data.meetsTargetMarketDetermination && !data.whyCustomerDoesNotMeetTargetMarket) {
      ctx.addIssue({
        code: 'custom',
        message: t('string.required', { ns: 'fields' }),
        path: ['whyCustomerDoesNotMeetTargetMarket'],
      });
    }

    if (data.payingReferralFees && !data.referralFeeEstimate) {
      ctx.addIssue({
        code: 'custom',
        message: t('string.required', { ns: 'fields' }),
        path: ['referralFeeEstimate'],
      });
    }
  });

export type BidDocumentEditorFormSchemaType = z.infer<typeof bidDocumentEditorFormSchema>;
