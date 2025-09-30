import { t } from '@nodifi/i18n';
import { NodifiEnumKindsExpense, NodifiEnumValuesFrequency } from '@nodifi/types';

export const situationOptions = [
  {
    value: NodifiEnumKindsExpense.EmployerProvided,
    label: t(NodifiEnumKindsExpense.EmployerProvided, { ns: 'kinds' }),
  },
  { value: NodifiEnumKindsExpense.Boarder, label: t(NodifiEnumKindsExpense.Boarder, { ns: 'kinds' }) },
  {
    value: NodifiEnumKindsExpense.LivingWithParents,
    label: t(NodifiEnumKindsExpense.LivingWithParents, { ns: 'kinds' }),
  },
  { value: NodifiEnumKindsExpense.RenterAgent, label: t(NodifiEnumKindsExpense.RenterAgent, { ns: 'kinds' }) },
  { value: NodifiEnumKindsExpense.RenterPrivate, label: t(NodifiEnumKindsExpense.RenterPrivate, { ns: 'kinds' }) },
] as const;

export const expensesFrequencyOptions = [
  {
    value: NodifiEnumValuesFrequency.Weekly,
    label: NodifiEnumValuesFrequency.Weekly,
  },
  {
    value: NodifiEnumValuesFrequency.Fortnightly,
    label: NodifiEnumValuesFrequency.Fortnightly,
  },
  {
    value: NodifiEnumValuesFrequency.Monthly,
    label: NodifiEnumValuesFrequency.Monthly,
  },
  {
    value: NodifiEnumValuesFrequency.Annual,
    label: NodifiEnumValuesFrequency.Annual,
  },
] as const;

export const CommercialAssetExpensesFormDefaults = {
  total: '',
  propertyExpenses: {
    ownerOccupiedPropertyMaintenance: '',
    ownerOccupiedCouncilRates: '',
    investmentPropertyMaintenance: '',
    investmentPropertyCouncilRates: '',
    bodyCorporateStrataLandTax: '',
  },
  utilitiesAndCommunications: {
    electricity: '',
    gas: '',
    water: '',
    phoneAndInternet: '',
    payTvAndStreamingServices: '',
  },
  insurances: {
    homeAndContentsInsurance: '',
    motorVehicleInsurance: '',
    otherVehicleInsurance: '',
    healthInsurance: '',
    sicknessAccidentIncomeLifeInsurance: '',
    otherInsurance: '',
  },
  education: {
    earlyChildhoodEducation: '',
    publicSchooling: '',
    privateSchooling: '',
    higherEducationAndCourses: '',
  },
  vehicleRunningCosts: {
    motorVehicleRegistration: '',
    motorVehicleMaintenance: '',
    motorVehicleFuel: '',
    otherVehicleRegistration: '',
    otherVehicleMaintenance: '',
    otherVehicleFuel: '',
  },
  otherGeneralLiving: {
    groceriesFoodAndAlcohol: '',
    clothingAndPersonalCare: '',
    medicalAndHealth: '',
    recreationAndEntertainment: '',
    holidaysAndTravel: '',
    gambling: '',
    publicTransportAndParking: '',
    petCare: '',
    familyMaintenance: '',
    otherGeneralLiving: '',
  },
};

export const ExpensesWizardSteps = {
  propertyExpenses: 'propertyExpenses',
  utilitiesAndCommunications: 'utilitiesAndCommunications',
  insurances: 'insurances',
  education: 'education',
  vehicleRunningCosts: 'vehicleRunningCosts',
  otherGeneralLiving: 'otherGeneralLiving',
} as const;
