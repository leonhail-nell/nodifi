import { partySchema, weightedAverageLeaseExpiryFormSchema } from '@/schemas';
import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { z } from 'zod';

export const weightedAverageLeaseExpiryCalculatorFormSchema = z.object({
  type: z.literal(CalculatorsEnumsCalculatorType.WeightedAverageLeaseExpiry),
  parties: z.array(partySchema),
  input: weightedAverageLeaseExpiryFormSchema,
});

export type WeightedAverageLeaseExpiryCalculatorFormSchemaType = z.infer<
  typeof weightedAverageLeaseExpiryCalculatorFormSchema
>;
