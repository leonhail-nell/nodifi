import {
  LendersIntegrationsPepperEnumConsumerIndustryType,
  LendersIntegrationsPepperEnumOccupation,
  LendersIntegrationsPepperEnumResidencyStatus,
} from '@nodifi/types';
import z from 'zod';

const pepperConsumerIncomeSchema = z.object({
  id: z.string(),
  jobTitle: z.string(),
  employerName: z.string(),
  occupation: z.nativeEnum(LendersIntegrationsPepperEnumOccupation).nullable(),
  industry: z.nativeEnum(LendersIntegrationsPepperEnumConsumerIndustryType).nullable(),
});

export const pepperConsumerPersonSchema = z.object({
  personId: z.string(),
  name: z.string(),
  email: z.string(),
  mobileNumber: z.string(),
  role: z.string(),
  terms: z.string(),
  displayResidencyStatus: z.boolean().nullable(),
  residencyStatus: z.nativeEnum(LendersIntegrationsPepperEnumResidencyStatus).nullable(),
  incomes: z.array(pepperConsumerIncomeSchema),
  hasAcceptedTerms: z.boolean(),
});

export type PepperConsumerPersonSchemaType = z.infer<typeof pepperConsumerPersonSchema>;
