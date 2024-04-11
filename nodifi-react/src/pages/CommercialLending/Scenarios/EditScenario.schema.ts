import { addressFieldFormSchema } from '@/components';
import {
  EnumsCommercialLendingAnzsicDescription,
  EnumsCommercialLendingProduct,
  NodifiEnumKindsBusiness,
} from '@/types/enums';
import { z } from 'zod';

export const commercialEntitySchema = z.object({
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

export const facilitySchema = z.object({
  key: z.string(),
  product: z.nativeEnum(EnumsCommercialLendingProduct).or(z.null()),
  lender: z.string().nullable(),
  existingLoan: z.string(),
  existingRepayment: z.string(),
  proposedLoan: z.string(),
  proposedRepayment: z.string(),
  securedBy: z.array(z.string()),
});

export const securitySchema = z.object({
  key: z.string(),
  description: z.string(),
});

export const commercialScenarioEntitySchema = z.object({
  id: z.string(),
  business: commercialEntitySchema,
  existingLending: z.string(),
  existingRepayment: z.string(),
  proposedLending: z.string(),
  proposedRepayment: z.string(),
  facilities: z.array(facilitySchema),
  securities: z.array(securitySchema),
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
  debtServicingMethod: z.union([z.literal('consolidated-group'), z.literal('businesses')]).nullable(),
  selectServicingScorecard: z.array(z.string()),
});

export type FacilitySchemaType = z.infer<typeof facilitySchema>;
export type ScenarioSchemaType = z.infer<typeof scenarioSchema>;
export type CommercialEntitySchemaType = z.infer<typeof commercialEntitySchema>;
export type ScenarioSchemaEntityType = z.infer<typeof commercialScenarioEntitySchema>;

export const editScenarioSchema = z.object({
  id: z.string(),
  name: z.string(),
  description: z.string(),
  securityComments: z.string(),
  proposedCreditConditions: z.string(),
  proposedPricing: z.string(),
  recommendations: z.string(),
  debtServicingMethod: z.union([z.literal('Consolidated Group'), z.literal('Select Businesses')]).nullable(),
  debtServicingBusinesses: z.array(
    z.object({
      name: z.string(),
      id: z.string(),
    })
  ),
});

export type EditScenarioSchemaType = z.infer<typeof editScenarioSchema>;
