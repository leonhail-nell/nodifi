import z from 'zod';

export const pepperConsumerSchema = z.object({
  example: z.string(),
});

export const pepperCommercialSchema = z.object({});

export const lenderSpecificDataSchema = z.union([
  // All schemas that can be submitted as lender-specific data.
  pepperConsumerSchema,
  pepperCommercialSchema,
]);

export type LenderSpecificDataSchemaType = z.infer<typeof lenderSpecificDataSchema>;
export type PepperConsumerSchemaType = z.infer<typeof pepperConsumerSchema>;
export type PepperCommercialSchemaType = z.infer<typeof pepperCommercialSchema>;
