import { EnablementQuotesEnumsClientRecommendationReason } from '@/types/enums';
import { t } from 'i18next';
import { z } from 'zod';

export const bidPreferenceSchema = z
  .object({
    cost: z.string().min(1, t('string.required', { ns: 'fields' })),
    customerStatedPriorities: z.string().min(1, t('string.required', { ns: 'fields' })),
    customerStatedNeedsAndObjectives: z.string().min(1, t('string.required', { ns: 'fields' })),
    customerPersonalCircumstances: z.string().min(1, t('string.required', { ns: 'fields' })),
    otherRationaleOrComments: z.string().min(1, t('string.required', { ns: 'fields' })),
    meetsTargetMarketDetermination: z.boolean(),
    recommendationReason: z.nativeEnum(EnablementQuotesEnumsClientRecommendationReason),
    whyCustomerDoesNotMeetTargetMarket: z.string().optional(),
  })
  .superRefine((data, ctx) => {
    if (!data.meetsTargetMarketDetermination && !data.whyCustomerDoesNotMeetTargetMarket) {
      ctx.addIssue({
        code: 'custom',
        message: t('string.required', { ns: 'fields' }),
        path: ['whyCustomerDoesNotMeetTargetMarket'],
      });
    }
  });

export type BidPreferenceSchemaType = z.infer<typeof bidPreferenceSchema>;
