import { z } from 'zod';
import { BankStatementToggleOptions } from '../constants';
import {
  educationSchema,
  insurancesSchema,
  otherGeneralLivingSchema,
  propertyExpensesSchema,
  utilitiesAndCommunicationsSchema,
  vehicleRunningCostsSchema,
} from './Expenses.schema';

export const bankStatementDataLivingExpensesSchema = z.object({
  total: z.string(),
  propertyExpenses: z
    .object({
      ownerOccupiedPropertyMaintenanceToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      ownerOccupiedCouncilRatesToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      investmentPropertyMaintenanceToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      investmentPropertyCouncilRatesToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      bodyCorporateStrataLandTaxToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
    })
    .extend(propertyExpensesSchema.shape),
  utilitiesAndCommunications: z
    .object({
      electricityToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      gasToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      waterToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      phoneAndInternetToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      payTvAndStreamingServicesToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
    })
    .extend(utilitiesAndCommunicationsSchema.shape),
  insurances: z
    .object({
      homeAndContentsInsuranceToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      motorVehicleInsuranceToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      otherVehicleInsuranceToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      healthInsuranceToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      sicknessAccidentIncomeLifeInsuranceToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      otherInsuranceToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
    })
    .extend(insurancesSchema.shape),
  education: z
    .object({
      earlyChildhoodEducationToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      publicSchoolingToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      privateSchoolingToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      higherEducationAndCoursesToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
    })
    .extend(educationSchema.shape),
  vehicleRunningCosts: z
    .object({
      motorVehicleRegistrationToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      motorVehicleMaintenanceToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      motorVehicleFuelToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      otherVehicleRegistrationToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      otherVehicleMaintenanceToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      otherVehicleFuelToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
    })
    .extend(vehicleRunningCostsSchema.shape),
  otherGeneralLiving: z
    .object({
      groceriesFoodAndAlcoholToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      clothingAndPersonalCareToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      medicalAndHealthToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      recreationAndEntertainmentToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      holidaysAndTravelToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      gamblingToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      publicTransportAndParkingToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      petCareToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      familyMaintenanceToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
      otherGeneralLivingToggle: z.nativeEnum(BankStatementToggleOptions).optional(),
    })
    .extend(otherGeneralLivingSchema.shape),
});

export type BankStatementDataLivingExpensesSchemaType = z.infer<typeof bankStatementDataLivingExpensesSchema>;
