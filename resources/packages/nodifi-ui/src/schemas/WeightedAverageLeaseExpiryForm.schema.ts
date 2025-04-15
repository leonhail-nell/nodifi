import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { z } from 'zod';
import { partySchema } from './Party.schema';
import { weightedAverageLeaseExpiryFormSchema } from './WeightedAverageLeaseExpiry.schema';

export const weightedAverageLeaseExpiryCalculatorFormSchema = z.object({
  type: z.literal(CalculatorsEnumsCalculatorType.WeightedAverageLeaseExpiry),
  parties: z.array(partySchema),
  input: weightedAverageLeaseExpiryFormSchema,
});

export type WeightedAverageLeaseExpiryCalculatorFormSchemaType = z.infer<
  typeof weightedAverageLeaseExpiryCalculatorFormSchema
>;
