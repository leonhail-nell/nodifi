import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useQuery } from '@tanstack/react-query';
import { ExpensesSchemaType } from '../../schemas';
import { DisplayableExpenses } from '../../types';

const transformLivingExpensesResponse = (
  data: App.ApplicationForms.Expenses.Data.Responses.LivingExpenseData
): ExpensesSchemaType & {
  displayableExpenses?: DisplayableExpenses;
} => {
  return {
    total: data.total.currency,
    propertyExpenses: {
      ownerOccupiedPropertyMaintenance: data.ownerOccupiedPropertyMaintenance.value,
      ownerOccupiedCouncilRates: data.ownerOccupiedCouncilRates.value,
      investmentPropertyMaintenance: data.investmentPropertyMaintenance.value,
      investmentPropertyCouncilRates: data.investmentPropertyCouncilRates.value,
      bodyCorporateStrataLandTax: data.bodyCorporateStrataLandTax.value,
    },
    utilitiesAndCommunications: {
      electricity: data.electricity.value,
      gas: data.gas.value,
      water: data.water.value,
      phoneAndInternet: data.phoneAndInternet.value,
      payTvAndStreamingServices: data.payTvAndStreamingServices.value,
    },
    insurances: {
      homeAndContentsInsurance: data.homeAndContentsInsurance.value,
      motorVehicleInsurance: data.motorVehicleInsurance.value,
      otherVehicleInsurance: data.otherVehicleInsurance.value,
      healthInsurance: data.healthInsurance.value,
      sicknessAccidentIncomeLifeInsurance: data.sicknessAccidentIncomeLifeInsurance.value,
      otherInsurance: data.otherInsurance.value,
    },
    education: {
      earlyChildhoodEducation: data.earlyChildhoodEducation.value,
      publicSchooling: data.publicSchooling.value,
      privateSchooling: data.privateSchooling.value,
      higherEducationAndCourses: data.higherEducationAndCourses.value,
    },
    vehicleRunningCosts: {
      motorVehicleRegistration: data.motorVehicleRegistration.value,
      motorVehicleMaintenance: data.motorVehicleMaintenance.value,
      motorVehicleFuel: data.motorVehicleFuel.value,
      otherVehicleRegistration: data.otherVehicleRegistration.value,
      otherVehicleMaintenance: data.otherVehicleMaintenance.value,
      otherVehicleFuel: data.otherVehicleFuel.value,
    },
    otherGeneralLiving: {
      groceriesFoodAndAlcohol: data.groceriesFoodAndAlcohol.value,
      clothingAndPersonalCare: data.clothingAndPersonalCare.value,
      medicalAndHealth: data.medicalAndHealth.value,
      recreationAndEntertainment: data.recreationAndEntertainment.value,
      holidaysAndTravel: data.holidaysAndTravel.value,
      gambling: data.gambling.value,
      publicTransportAndParking: data.publicTransportAndParking.value,
      petCare: data.petCare.value,
      familyMaintenance: data.familyMaintenance.value,
      otherGeneralLiving: data.otherGeneralLiving.value,
    },
    displayableExpenses: {
      dependantExpenses: data.displayDependantExpenses,
      ownerOccupiedExpenses: data.displayOwnerOccupiedExpenses,
      investmentPropertyExpenses: data.displayInvestmentPropertyExpenses,
      propertyExpenses: data.displayOwnerOccupiedExpenses || data.displayInvestmentPropertyExpenses,
      vehicleExpenses: data.displayVehicleExpenses,
      otherVehicleExpenses: data.displayOtherVehicleExpenses,
      anyVehicleExpenses: data.displayVehicleExpenses || data.displayOtherVehicleExpenses,
    },
  };
};

export const useMonthlyLivingExpensesForPerson = (
  application?: string,
  person?: string,
  options?: { enabled?: boolean }
) => {
  return useQuery({
    queryKey: queryKeys.applications.forms.people.expensesLiving(application ?? '', person ?? ''),
    queryFn: () =>
      clientApi.get<App.ApplicationForms.Expenses.Data.Responses.LivingExpenseData>(
        `applications/${application}/forms/people/${person}/expenses/living`
      ),
    select: transformLivingExpensesResponse,
    enabled: !!application && !!person && options?.enabled,
  });
};
