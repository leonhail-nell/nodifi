import { partySchema, statementOfPositionFormSchema } from '@/schemas';
import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import { z } from 'zod';

export const statementOfPositionCalculatorFormSchema = z.object({
  type: z.literal(CalculatorsEnumsCalculatorType.StatementOfPosition),
  parties: z.array(partySchema),
  input: statementOfPositionFormSchema,
});

export type StatementOfPositionCalculatorFormSchemaType = z.infer<typeof statementOfPositionCalculatorFormSchema>;
