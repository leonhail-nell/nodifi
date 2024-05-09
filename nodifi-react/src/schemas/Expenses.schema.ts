import { z } from 'zod';

export const propertyExpensesSchema = z.object({
  ownerOccupiedPropertyMaintenance: z.string(),
  ownerOccupiedCouncilRates: z.string(),
  investmentPropertyMaintenance: z.string(),
  investmentPropertyCouncilRates: z.string(),
  corporateStrataAndLandTax: z.string(),
});

export const utilitiesAndCommunicationsSchema = z.object({
  electricity: z.string(),
  gas: z.string(),
  water: z.string(),
  phoneAndInternet: z.string(),
  payTVandSteamingServices: z.string(),
});

export const insurancesSchema = z.object({
  homeAndContentsInsurance: z.string(),
  motorVehicleInsurance: z.string(),
  otherVehicleInsurance: z.string(),
  healthInsurance: z.string(),
  sicknessAccidentIncomeLifeInsurance: z.string(),
  otherInsurance: z.string(),
});

export const educationSchema = z.object({
  earlyChildhoodEducation: z.string(),
  publicSchooling: z.string(),
  privateSchooling: z.string(),
  higherEducationAndCourses: z.string(),
});

export const vehicleRunningCostsSchema = z.object({
  motorVehicleRegistration: z.string(),
  motorVehicleMaintenance: z.string(),
  motorVehicleFuel: z.string(),
  otherVehicleRegistration: z.string(),
  otherVehicleMaintenance: z.string(),
  otherVehicleFuel: z.string(),
});

export const otherGeneralLivingSchema = z.object({
  groceriesFoodAndAlcohol: z.string(),
  clothingAndPersonalCare: z.string(),
  medicalAndHealth: z.string(),
  recreationAndEntertainment: z.string(),
  holidayAndTravel: z.string(),
  gambling: z.string(),
  publicTransportAndParking: z.string(),
  petCare: z.string(),
  familyMaintenance: z.string(),
  otherGeneralLiving: z.string(),
});

export const expensesSchema = z.object({
  propertyExpenses: propertyExpensesSchema,
  utilitiesAndCommunications: utilitiesAndCommunicationsSchema,
  insurances: insurancesSchema,
  education: educationSchema,
  vehicleRunningCosts: vehicleRunningCostsSchema,
  otherGeneralLiving: otherGeneralLivingSchema,
});

export type ExpensesSchemaType = z.infer<typeof expensesSchema>;
