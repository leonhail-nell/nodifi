import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { ExpensesSchemaType } from '../../../schemas';

type EditPreferencesAndPrioritiesRequest = {
  application: string;
  data: ExpensesSchemaType;
};

type UseEditMonthlyLivingExpenses = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useEditMonthlyLivingExpenses = ({ onSuccess, onError }: UseEditMonthlyLivingExpenses = {}) => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEditMonthlyLivingExpenses'],
    mutationFn: ({ application, data }: EditPreferencesAndPrioritiesRequest) =>
      clientApi.patch(`applications/${application}/forms/expenses/living`, {
        ...data.propertyExpenses,
        ...data.utilitiesAndCommunications,
        ...data.insurances,
        ...data.education,
        ...data.vehicleRunningCosts,
        ...data.otherGeneralLiving,
      }),
    onSuccess: (_, { application }) => {
      onSuccess?.();
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
    onError: () => onError?.(),
  });
};
