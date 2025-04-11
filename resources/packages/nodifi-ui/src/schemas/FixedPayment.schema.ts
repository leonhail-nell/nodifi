import { EnumsFinancialMethod } from '@nodifi/types';
import { z } from 'zod';

export const fixedPaymentSchema = z.object({
  method: z.nativeEnum(EnumsFinancialMethod),
  amount: z.string(),
  percentage: z.string(),
});

export type FixedPaymentSchema = z.infer<typeof fixedPaymentSchema>;
