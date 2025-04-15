import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { MonthlyLivingExpensesOldFormSchemaType } from '../../../schemas';

const transformLivingExpensesResponse = (
  data: App.ApplicationForms.Expenses.Data.Responses.LivingExpenseData
): MonthlyLivingExpensesOldFormSchemaType => {
  // Note we are using the same keys from the edit mutation. This allows us to use
  // the old controllers and have backwards compatibility
  return {
    foodAndClothing: data.groceriesFoodAndAlcohol.value,
    transport: data.motorVehicleMaintenance.value,
    utilitiesAndRates: data.electricity.value,
    lifestyle: data.recreationAndEntertainment.value,
    tvAndCommunication: data.phoneAndInternet.value,
    childCareFees: data.earlyChildhoodEducation.value,
    familyMaintenance: data.familyMaintenance.value,
    insurance: data.homeAndContentsInsurance.value,
    education: data.publicSchooling.value,
    otherLivingExpenses: data.otherGeneralLiving.value,
  };
};

export const useMonthlyLivingExpensesOld = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: ['applications', application, 'forms', 'expenses', 'living'],
    queryFn: () =>
      client.get<App.ApplicationForms.Expenses.Data.Responses.LivingExpenseData>(
        `applications/${application}/forms/expenses/living`
      ),
    select: transformLivingExpensesResponse,
    enabled: !!application,
  });
};
