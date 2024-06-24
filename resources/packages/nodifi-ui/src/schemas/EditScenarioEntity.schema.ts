import { removeNonNumeric } from '@/utils';
import { t } from 'i18next';
import { z } from 'zod';

export const scenarioEntitySecuritySchema = z.object({
  key: z.string(),
  description: z.string(),
});

export const scenarioEntityFacilitySchema = z.object({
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
  businessId: z.string({ message: t('common.required', { ns: 'fields', field: 'A business' }) }),
  name: z.string(),
  facilities: z.array(scenarioEntityFacilitySchema),
  securities: z.array(scenarioEntitySecuritySchema),
});

export type EditScenarioEntitySchemaType = z.infer<typeof editScenarioEntitySchema>;
export type EditScenarioEntityFacilitySchemaType = z.infer<typeof scenarioEntityFacilitySchema>;
export type EditScenarioEntitySecuritySchemaType = z.infer<typeof scenarioEntitySecuritySchema>;
