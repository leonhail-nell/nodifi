import { removeNonNumeric } from '@nodifi/utils';
import { z } from 'zod';

export const propertyExpensesSchema = z.object({
  ownerOccupiedPropertyMaintenance: z.string().transform(removeNonNumeric),
  ownerOccupiedCouncilRates: z.string().transform(removeNonNumeric),
  investmentPropertyMaintenance: z.string().transform(removeNonNumeric),
  investmentPropertyCouncilRates: z.string().transform(removeNonNumeric),
  bodyCorporateStrataLandTax: z.string().transform(removeNonNumeric),
});

export const utilitiesAndCommunicationsSchema = z.object({
  electricity: z.string().transform(removeNonNumeric),
  gas: z.string().transform(removeNonNumeric),
  water: z.string().transform(removeNonNumeric),
  phoneAndInternet: z.string().transform(removeNonNumeric),
  payTvAndStreamingServices: z.string().transform(removeNonNumeric),
});

export const insurancesSchema = z.object({
  homeAndContentsInsurance: z.string().transform(removeNonNumeric),
  motorVehicleInsurance: z.string().transform(removeNonNumeric),
  otherVehicleInsurance: z.string().transform(removeNonNumeric),
  healthInsurance: z.string().transform(removeNonNumeric),
  sicknessAccidentIncomeLifeInsurance: z.string().transform(removeNonNumeric),
  otherInsurance: z.string().transform(removeNonNumeric),
});

export const educationSchema = z.object({
  earlyChildhoodEducation: z.string().transform(removeNonNumeric),
  publicSchooling: z.string().transform(removeNonNumeric),
  privateSchooling: z.string().transform(removeNonNumeric),
  higherEducationAndCourses: z.string().transform(removeNonNumeric),
});

export const vehicleRunningCostsSchema = z.object({
  motorVehicleRegistration: z.string().transform(removeNonNumeric),
  motorVehicleMaintenance: z.string().transform(removeNonNumeric),
  motorVehicleFuel: z.string().transform(removeNonNumeric),
  otherVehicleRegistration: z.string().transform(removeNonNumeric),
  otherVehicleMaintenance: z.string().transform(removeNonNumeric),
  otherVehicleFuel: z.string().transform(removeNonNumeric),
});

export const otherGeneralLivingSchema = z.object({
  groceriesFoodAndAlcohol: z.string().transform(removeNonNumeric),
  clothingAndPersonalCare: z.string().transform(removeNonNumeric),
  medicalAndHealth: z.string().transform(removeNonNumeric),
  recreationAndEntertainment: z.string().transform(removeNonNumeric),
  holidaysAndTravel: z.string().transform(removeNonNumeric),
  gambling: z.string().transform(removeNonNumeric),
  publicTransportAndParking: z.string().transform(removeNonNumeric),
  petCare: z.string().transform(removeNonNumeric),
  familyMaintenance: z.string().transform(removeNonNumeric),
  otherGeneralLiving: z.string().transform(removeNonNumeric),
});

export const expensesSchema = z.object({
  total: z.string(),
  propertyExpenses: propertyExpensesSchema,
  utilitiesAndCommunications: utilitiesAndCommunicationsSchema,
  insurances: insurancesSchema,
  education: educationSchema,
  vehicleRunningCosts: vehicleRunningCostsSchema,
  otherGeneralLiving: otherGeneralLivingSchema,
});

export type ExpensesSchemaType = z.infer<typeof expensesSchema>;
