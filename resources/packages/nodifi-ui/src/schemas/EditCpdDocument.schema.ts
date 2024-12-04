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
    referralPartnerName: z.string().optional(),
    referralFeeEstimate: z.string().optional(),
    hasChangingCircumstances: z.boolean().nullable(),
    changingCircumstancesDetails: z.string().optional(),
  })
  .superRefine((data, ctx) => {
    if (data.hasChangingCircumstances === null) {
      ctx.addIssue({
        code: 'custom',
        message: t('string.required', { ns: 'fields' }),
        path: ['hasChangingCircumstances'],
      });
    }

    if (data.meetsTargetMarketDetermination === null) {
      ctx.addIssue({
        code: 'custom',
        message: t('string.required', { ns: 'fields' }),
        path: ['meetsTargetMarketDetermination'],
      });
    }

    if (data.payingReferralFees === null) {
      ctx.addIssue({
        code: 'custom',
        message: t('string.required', { ns: 'fields' }),
        path: ['payingReferralFees'],
      });
    }

    if (data.hasChangingCircumstances && !data.changingCircumstancesDetails) {
      ctx.addIssue({
        code: 'custom',
        message: t('string.required', { ns: 'fields' }),
        path: ['changingCircumstancesDetails'],
      });
    }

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

    if (data.payingReferralFees && !data.referralPartnerName) {
      ctx.addIssue({
        code: 'custom',
        message: t('string.required', { ns: 'fields' }),
        path: ['referralPartnerName'],
      });
    }
  });

export type EditCpdDocumentSchemaType = z.infer<typeof editCpdDocumentSchema>;
