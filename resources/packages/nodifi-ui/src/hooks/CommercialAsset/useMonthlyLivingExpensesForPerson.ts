import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { MonthlyLivingExpensesOldFormSchemaType } from '../../schemas';
import { QueryKeys } from '../../utils';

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

export const useMonthlyLivingExpensesForPerson = (application?: string, person?: string) => {
  const { client } = useHttpClientContext();

  return useQuery({
    queryKey: QueryKeys.applications.forms.people.expensesLiving(application ?? '', person ?? ''),
    queryFn: () =>
      client.get<App.ApplicationForms.Expenses.Data.Responses.LivingExpenseData>(
        `applications/${application}/forms/people/${person}/expenses/living`
      ),
    select: transformLivingExpensesResponse,
    enabled: !!application && !!person,
  });
};
