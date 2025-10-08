import { dateInUtc } from '@nodifi/utils';
import { z } from 'zod';

export const editLoanPayoutSchema = z.object({
  quotedPayoutAmount: z.string(),
  quotedPayoutExpiryDate: z.date().nullable().transform(dateInUtc),
  actualPayoutAmount: z.string(),
  actualPayoutDate: z.date().nullable().transform(dateInUtc),
});

export type EditLoanPayoutSchemaType = z.infer<typeof editLoanPayoutSchema>;
