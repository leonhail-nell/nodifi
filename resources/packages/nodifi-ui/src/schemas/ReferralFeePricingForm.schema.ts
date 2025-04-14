import { t } from '@nodifi/i18n';
import { EnumsReferralHubsReferralHubFeeType, EnumsReferralHubsReferralHubLoanType } from '@nodifi/types';
import { z } from 'zod';

export const flatFee = z
  .object({
    minimumNaf: z.string().nullable(),
    maximumNaf: z.string().nullable(),
    feePaid: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Fee Paid' }) }),
  })
  .superRefine(({ minimumNaf, maximumNaf }, ctx) => {
    if (maximumNaf && minimumNaf && parseFloat(maximumNaf) <= parseFloat(minimumNaf)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Amount to can not be less than amount from.',
        path: ['maximumNaf'],
      });
    }
  });

export const percentageFee = z
  .object({
    amount: z.string().nullable(),
    maximum: z.string().nullable(),
  })
  .superRefine(({ amount, maximum }, ctx) => {
    if (!amount) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('common.required', { ns: 'fields', field: 'Amount' }),
        path: ['amount'],
      });
    }

    if (amount && parseInt(amount) === 0) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('number.greaterThanZero', { ns: 'fields', field: 'Amount' }),
        path: ['amount'],
      });
    }

    if (maximum && parseInt(maximum) === 0) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('number.notEqualToZero', { ns: 'fields', field: 'Maximum' }),
        path: ['maximum'],
      });
    }
  });

export const referralFeePricingSchema = z.object({
  loanType: z.nativeEnum(EnumsReferralHubsReferralHubLoanType, {
    required_error: t('common.required', { ns: 'fields', field: 'Loan Type' }),
  }),
  feeType: z.nativeEnum(EnumsReferralHubsReferralHubFeeType, {
    required_error: t('common.required', { ns: 'fields', field: 'Pricing Method' }),
  }),
  flatFee: z.array(flatFee).superRefine((items, ctx) => {
    items.forEach((item, index) => {
      const isLastItem = index === items.length - 1;

      if (item.maximumNaf === '' && !isLastItem) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Amount to can not be less than amount from.',
          path: [index, 'maximumNaf'],
        });
      }
    });
  }),
  percentageFee: z.array(percentageFee),
});

export const referralFeePricingFormSchema = z.array(referralFeePricingSchema);

export type FlatFeeSchemaType = z.infer<typeof flatFee>;
export type PercentageFeeSchemaType = z.infer<typeof percentageFee>;
export type ReferralFeePricingSchemaType = z.infer<typeof referralFeePricingSchema>;
export type ReferralFeePricingFormSchemaType = z.infer<typeof referralFeePricingFormSchema>;
