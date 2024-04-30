import { weightedAverageLeaseExpiryFormSchema } from '@/components';
import { partySchema } from '@/schemas';
import { CalculatorsEnumsCalculatorType } from '@/types/enums';
import { z } from 'zod';

export const weightedAverageLeaseExpiryCalculatorFormSchema = z.object({
  type: z.literal(CalculatorsEnumsCalculatorType.WeightedAverageLeaseExpiry),
  parties: z.array(partySchema),
  input: weightedAverageLeaseExpiryFormSchema,
});

export type WeightedAverageLeaseExpiryCalculatorFormSchemaType = z.infer<
  typeof weightedAverageLeaseExpiryCalculatorFormSchema
>;
