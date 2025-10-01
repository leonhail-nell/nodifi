import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { ExpensesSchemaType } from '../../../schemas';

const transformLivingExpensesResponse = (
  data: App.ApplicationForms.Expenses.Data.Responses.LivingExpenseData
): ExpensesSchemaType => {
  const utilisePlaceholder = (value: string) => {
    return value === '0.00' ? '' : value;
  };

  return {
    total: data.total.currency,
    propertyExpenses: {
      ownerOccupiedPropertyMaintenance: utilisePlaceholder(data.ownerOccupiedPropertyMaintenance.value),
      ownerOccupiedCouncilRates: utilisePlaceholder(data.ownerOccupiedCouncilRates.value),
      investmentPropertyMaintenance: utilisePlaceholder(data.investmentPropertyMaintenance.value),
      investmentPropertyCouncilRates: utilisePlaceholder(data.investmentPropertyCouncilRates.value),
      bodyCorporateStrataLandTax: utilisePlaceholder(data.bodyCorporateStrataLandTax.value),
    },
    utilitiesAndCommunications: {
      electricity: utilisePlaceholder(data.electricity.value),
      gas: utilisePlaceholder(data.gas.value),
      water: utilisePlaceholder(data.water.value),
      phoneAndInternet: utilisePlaceholder(data.phoneAndInternet.value),
      payTvAndStreamingServices: utilisePlaceholder(data.payTvAndStreamingServices.value),
    },
    insurances: {
      homeAndContentsInsurance: utilisePlaceholder(data.homeAndContentsInsurance.value),
      motorVehicleInsurance: utilisePlaceholder(data.motorVehicleInsurance.value),
      otherVehicleInsurance: utilisePlaceholder(data.otherVehicleInsurance.value),
      healthInsurance: utilisePlaceholder(data.healthInsurance.value),
      sicknessAccidentIncomeLifeInsurance: utilisePlaceholder(data.sicknessAccidentIncomeLifeInsurance.value),
      otherInsurance: utilisePlaceholder(data.otherInsurance.value),
    },
    education: {
      earlyChildhoodEducation: utilisePlaceholder(data.earlyChildhoodEducation.value),
      publicSchooling: utilisePlaceholder(data.publicSchooling.value),
      privateSchooling: utilisePlaceholder(data.privateSchooling.value),
      higherEducationAndCourses: utilisePlaceholder(data.higherEducationAndCourses.value),
    },
    vehicleRunningCosts: {
      motorVehicleRegistration: utilisePlaceholder(data.motorVehicleRegistration.value),
      motorVehicleMaintenance: utilisePlaceholder(data.motorVehicleMaintenance.value),
      motorVehicleFuel: utilisePlaceholder(data.motorVehicleFuel.value),
      otherVehicleRegistration: utilisePlaceholder(data.otherVehicleRegistration.value),
      otherVehicleMaintenance: utilisePlaceholder(data.otherVehicleMaintenance.value),
      otherVehicleFuel: utilisePlaceholder(data.otherVehicleFuel.value),
    },
    otherGeneralLiving: {
      groceriesFoodAndAlcohol: utilisePlaceholder(data.groceriesFoodAndAlcohol.value),
      clothingAndPersonalCare: utilisePlaceholder(data.clothingAndPersonalCare.value),
      medicalAndHealth: utilisePlaceholder(data.medicalAndHealth.value),
      recreationAndEntertainment: utilisePlaceholder(data.recreationAndEntertainment.value),
      holidaysAndTravel: utilisePlaceholder(data.holidaysAndTravel.value),
      gambling: utilisePlaceholder(data.gambling.value),
      publicTransportAndParking: utilisePlaceholder(data.publicTransportAndParking.value),
      petCare: utilisePlaceholder(data.petCare.value),
      familyMaintenance: utilisePlaceholder(data.familyMaintenance.value),
      otherGeneralLiving: utilisePlaceholder(data.otherGeneralLiving.value),
    },
  };
};

export const useMonthlyLivingExpenses = (application?: string) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'expenses', 'living'],
    queryFn: () =>
      clientApi.get<App.ApplicationForms.Expenses.Data.Responses.LivingExpenseData>(
        `applications/${application}/forms/expenses/living`
      ),
    select: transformLivingExpensesResponse,
    enabled: !!application,
  });
};
