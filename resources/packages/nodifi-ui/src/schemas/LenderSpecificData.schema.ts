import z from 'zod';
import { pepperConsumerSchema } from './PepperConsumer.schema';

const pepperCommercialSchema = z.object({});

export const lenderSpecificDataSchema = z.union([
  // All schemas that can be submitted as lender-specific data.
  pepperConsumerSchema,
  pepperCommercialSchema,
]);

export type LenderSpecificDataSchemaType = z.infer<typeof lenderSpecificDataSchema>;
