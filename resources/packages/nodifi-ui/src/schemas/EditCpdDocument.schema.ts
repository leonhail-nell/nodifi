import { EnumsReferralHubsReferralHubFeeType } from '@/types/enums';
import { t } from 'i18next';
import z from 'zod';

export const editCpdDocumentSchema = z
  .object({
    recommendationReason: z.string().min(1, t('string.required', { ns: 'fields' })),
    meetsTargetMarketDetermination: z.boolean().nullable(),
    whyCustomerDoesNotMeetTargetMarket: z.string().optional(),
    payingReferralFees: z.boolean().nullable(),
    referralFeeMethod: z.nativeEnum(EnumsReferralHubsReferralHubFeeType),
    referralFeeEstimate: z.string().optional(),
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

export type EditCpdDocumentSchemaType = z.infer<typeof editCpdDocumentSchema>;
