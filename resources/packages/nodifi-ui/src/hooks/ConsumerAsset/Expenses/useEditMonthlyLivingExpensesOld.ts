import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { MonthlyLivingExpensesOldFormSchemaType } from '../../../schemas';

type EditMonthlyLivingExpensesOldRequest = {
  application: string;
  data: MonthlyLivingExpensesOldFormSchemaType;
};

type UseEditMonthlyLivingExpensesOld = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useEditMonthlyLivingExpensesOld = ({ onSuccess, onError }: UseEditMonthlyLivingExpensesOld = {}) => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEditMonthlyLivingExpensesOld'],
    mutationFn: ({ application, data }: EditMonthlyLivingExpensesOldRequest) => {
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

      return client.patch(`applications/${application}/forms/expenses/living`, payload);
    },
    onSuccess: (_, { application }) => {
      onSuccess?.();
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'expenses'] });
    },
    onError: () => onError?.(),
  });
};
