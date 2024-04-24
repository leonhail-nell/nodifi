import { removeNonNumeric } from '@/utils';
import { z } from 'zod';

export const securitySchema = z.object({
  key: z.string(),
  description: z.string(),
});

export const facilitySchema = z.object({
  key: z.string(),
  product: z.string().nullable(),
  lender: z
    .object({
      created: z.boolean(),
      value: z.string(),
      label: z.string(),
    })
    .nullable(),
  existingLoan: z.string().transform(removeNonNumeric),
  existingRepayment: z.string().transform(removeNonNumeric),
  proposedLoan: z.string().transform(removeNonNumeric),
  proposedRepayment: z.string().transform(removeNonNumeric),
  securedBy: z.array(z.object({ key: z.string() })),
});

export const editScenarioEntitySchema = z.object({
  businessId: z.string(),
  name: z.string(),
  facilities: z.array(facilitySchema),
  securities: z.array(securitySchema),
});

export type EditScenarioEntitySchemaType = z.infer<typeof editScenarioEntitySchema>;
export type EditScenarioEntityFacilitySchemaType = z.infer<typeof facilitySchema>;
export type EditScenarioEntitySecuritySchemaType = z.infer<typeof securitySchema>;
