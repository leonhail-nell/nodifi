import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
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
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEditMonthlyLivingExpenses'],
    mutationFn: ({ application, data }: EditPreferencesAndPrioritiesRequest) =>
      client.patch(`applications/${application}/forms/expenses/living`, {
        ...data.propertyExpenses,
        ...data.utilitiesAndCommunications,
        ...data.insurances,
        ...data.education,
        ...data.vehicleRunningCosts,
        ...data.otherGeneralLiving,
      }),
    onSuccess: (_, { application }) => {
      onSuccess?.();
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
    onError: () => onError?.(),
  });
};
