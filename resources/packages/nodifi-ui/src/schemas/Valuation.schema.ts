import { EnumsPurchasesValuationMethod } from '@nodifi/types';
import { isNonFutureDate } from '@nodifi/utils';
import { z } from 'zod';

export const valuationSchema = z.object({
  valuerName: z.string(),
  valuationMethod: z.enum(EnumsPurchasesValuationMethod).nullable(),
  valuationAmount: z.string(),
  valuationDate: z
    .date()
    .refine(isNonFutureDate, { error: 'Valuation date cannot be in the future' })
    .or(z.undefined())
    .nullable(),
});

export type ValuationSchemaType = z.infer<typeof valuationSchema>;
