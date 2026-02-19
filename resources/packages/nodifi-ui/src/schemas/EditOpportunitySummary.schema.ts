import { isNonFutureDate } from '@nodifi/utils';
import z from 'zod';

export const editOpportunitySummarySchema = z.object({
  approvalConditions: z.string().nullable(),
  settlementConditions: z.string().nullable(),
  approvalDate: z.date().refine(isNonFutureDate, { error: 'Approved Date cannot be in the future' }).nullable(),
});

export type EditOpportunitySummarySchemaType = z.infer<typeof editOpportunitySummarySchema>;
