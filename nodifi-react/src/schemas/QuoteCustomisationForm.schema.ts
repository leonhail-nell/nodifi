import { BrokerageMethods } from '@/constants';
import { z } from 'zod';

export const quoteCustomisationFormSchema = z.object({
  originationFee: z.string().min(1, { message: 'Origination Fee required' }),
  customerRateReduction: z.string().min(1, { message: 'Customer Rate Reduction required' }),
});

const quoteCustomisationCommercialBase = z.object({
  originationFee: z.string().min(1, { message: 'Origination Fee required' }),
  brokerageMethod: z.union([z.literal('$'), z.literal('%'), z.literal('preferredRate')], {
    required_error: 'Brokerage Method required',
  }),
  brokerageAmount: z.string(),
  preferredRate: z.string(),
});

export const quoteCustomisationCommercialFormSchema = quoteCustomisationCommercialBase.superRefine((value, ctx) => {
  if (
    (value.brokerageMethod === BrokerageMethods.dollar || value.brokerageMethod === BrokerageMethods.percent) &&
    (!value.brokerageAmount || value.brokerageAmount === '')
  ) {
    ctx.addIssue({
      code: z.ZodIssueCode.custom,
      path: ['brokerageAmount'],
      message: 'Brokerage Amount required',
    });
    return;
  }

  if (
    value.brokerageMethod === BrokerageMethods.preferredRate &&
    (!value.preferredRate || value.preferredRate === '')
  ) {
    ctx.addIssue({
      code: z.ZodIssueCode.custom,
      path: ['preferredRate'],
      message: 'Preferred Rate required',
    });
    return;
  }
});

export type QuoteCustomisationFormSchemaType = z.infer<typeof quoteCustomisationFormSchema>;

export type QuoteCustomisationCommercialFormSchemaType = z.infer<typeof quoteCustomisationCommercialFormSchema>;
