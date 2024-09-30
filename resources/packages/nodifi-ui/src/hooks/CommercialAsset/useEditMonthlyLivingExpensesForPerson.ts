import { useHttpClientContext } from '@/providers';
import { MonthlyLivingExpensesOldFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type EditMonthlyLivingExpensesOldRequest = {
  application: string;
  person: string;
  data: MonthlyLivingExpensesOldFormSchemaType;
};

type UseEditMonthlyLivingExpensesOld = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useEditMonthlyLivingExpensesForPerson = ({ onSuccess, onError }: UseEditMonthlyLivingExpensesOld = {}) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEditMonthlyLivingExpensesForPerson'],
    mutationFn: ({ application, person, data }: EditMonthlyLivingExpensesOldRequest) => {
      // Note we are using the keys that map to the new expenses values. This allows us to use
      // the old controllers and have backwards compatibility
      const payload = {
        groceriesFoodAndAlcohol: data.foodAndClothing,
        motorVehicleMaintenance: data.transport,
        electricity: data.utilitiesAndRates,
        recreationAndEntertainment: data.lifestyle,
        phoneAndInternet: data.tvAndCommunication,
        earlyChildhoodEducation: data.childCareFees,
        familyMaintenance: data.familyMaintenance,
        homeAndContentsInsurance: data.insurance,
        publicSchooling: data.education,
        otherGeneralLiving: data.otherLivingExpenses,
      };

      return client.patch(`applications/${application}/forms/people/${person}/expenses/living`, payload);
    },
    onSuccess: (_, { application }) => {
      onSuccess?.();
      queryClient.resetQueries({ queryKey: ['useMonthlyLivingExpenses', application] });
      queryClient.resetQueries({ queryKey: ['useMonthlyLivingExpensesForPerson', application] });
    },
    onError: () => onError?.(),
  });
};
