import {
  EnumsCommercialLendingAnzsicDescription,
  EnumsCommercialLendingDebtServicingMethod,
  EnumsCommercialLendingProduct,
  NodifiEnumKindsBusiness,
} from '@nodifi/types';
import { z } from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const scenarioCommercialEntitySchema = z.object({
  id: z.string(),
  entityType: z.nativeEnum(NodifiEnumKindsBusiness).nullable(),
  abn: z.string().or(z.literal('')),
  acn: z.string().or(z.literal('')),
  legalEntityName: z.string(),
  businessName: z.string(),
  industry: z.nativeEnum(EnumsCommercialLendingAnzsicDescription).or(z.null()),
  address: addressFieldFormSchema.partial(),
  website: z.string(),
  abnRegistrationDate: z.date().or(z.null()),
  gstRegistrationDate: z.date().or(z.null()),
  businessNotes: z.string(),
});

export const scenarioFacilitySchema = z.object({
  key: z.string(),
  product: z.nativeEnum(EnumsCommercialLendingProduct).or(z.null()),
  lender: z.string().nullable(),
  existingLoan: z.string(),
  existingRepayment: z.string(),
  proposedLoan: z.string(),
  proposedRepayment: z.string(),
  securedBy: z.array(z.string()),
});

export const scenarioSecuritySchema = z.object({
  key: z.string(),
  description: z.string(),
});

export const commercialScenarioEntitySchema = z.object({
  id: z.string(),
  business: scenarioCommercialEntitySchema,
  existingLending: z.string(),
  existingRepayment: z.string(),
  proposedLending: z.string(),
  proposedRepayment: z.string(),
  facilities: z.array(scenarioFacilitySchema),
  securities: z.array(scenarioSecuritySchema),
});

export const scenarioSchema = z.object({
  id: z.string(),
  name: z.string(),
  description: z.string(),
  securityComments: z.string(),
  proposedCreditConditions: z.string(),
  proposedPricing: z.string(),
  recommendations: z.string(),
  proposedLending: z.string(),
  entities: z.array(commercialScenarioEntitySchema),
  debtServicingMethod: z.nativeEnum(EnumsCommercialLendingDebtServicingMethod).or(z.null()),
  selectServicingScorecard: z.array(z.string()),
});

export type ScenarioFacilitySchemaType = z.infer<typeof scenarioFacilitySchema>;
export type ScenarioSchemaType = z.infer<typeof scenarioSchema>;
export type ScenarioCommercialEntitySchemaType = z.infer<typeof scenarioCommercialEntitySchema>;
export type ScenarioSchemaEntityType = z.infer<typeof commercialScenarioEntitySchema>;

export const editScenarioSchema = z.object({
  id: z.string(),
  name: z.string(),
  description: z.string(),
  securityComments: z.string(),
  proposedCreditConditions: z.string(),
  proposedPricing: z.string(),
  recommendations: z.string(),
  debtServicingMethod: z.nativeEnum(EnumsCommercialLendingDebtServicingMethod).or(z.null()),
  debtServicingBusinesses: z.array(z.string()),
  isPrimary: z.boolean().optional(),
});

export type EditScenarioSchemaType = z.infer<typeof editScenarioSchema>;
