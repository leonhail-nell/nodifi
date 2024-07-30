import { EnumsReferralHubsReferralHubFeeType, EnumsReferralHubsReferralHubLoanType } from '@/types/enums';
import { t } from 'i18next';
import { z } from 'zod';

export const financeAmount = z
  .object({
    amountFrom: z.string(),
    amountTo: z.string(),
    feePaid: z.string(),
  })
  .superRefine(({ amountFrom, amountTo }, ctx) => {
    if (amountFrom && amountTo && parseFloat(amountTo) <= parseFloat(amountFrom)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Error. Amount to can not be less than amount from.',
        path: ['amountTo'],
      });
    }
  });

export const referralFeePricing = z.object({
  pricingMethod: z.nativeEnum(EnumsReferralHubsReferralHubFeeType, {
    required_error: t('common.required', { ns: 'fields', field: 'Pricing Method' }),
  }),
  financeAmount: z.array(financeAmount),
  percentageAmount: z.string(),
  upToMaximum: z.string(),
});

export const referralFeePricingFormSchema = z.object({
  [EnumsReferralHubsReferralHubLoanType.ConsumerAsset]: referralFeePricing,
  [EnumsReferralHubsReferralHubLoanType.PersonalLoan]: referralFeePricing,
  [EnumsReferralHubsReferralHubLoanType.CommercialAsset]: referralFeePricing,
  [EnumsReferralHubsReferralHubLoanType.BusinessFunding]: referralFeePricing,
});

export type ReferralFeePricingFormSchemaType = z.infer<typeof referralFeePricingFormSchema>;
