import { BrokerageMethods } from '@/constants';
import { z } from 'zod';

export const quoteCustomisationFormSchema = z
  .object({
    isForBusiness: z.boolean().optional(),
    originationFee: z.string().min(1, { message: 'Origination Fee required' }),
    customerRateReduction: z.string().optional(),
    brokerageMethod: z.union([z.literal('$'), z.literal('%'), z.literal('preferredRate')]).optional(),
    brokerageAmount: z.string().optional(),
    preferredRate: z.string().optional(),
  })
  .superRefine((value, ctx) => {
    if (!value.isForBusiness && !value.customerRateReduction) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['customerRateReduction'],
        message: 'Customer Rate Reduction required',
      });
      return;
    }

    if (value.isForBusiness && !value.brokerageMethod) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        path: ['brokerageMethod'],
        message: 'Brokerage Method required',
      });
      return;
    }

    if (
      value.isForBusiness &&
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
      value.isForBusiness &&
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
