import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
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
    onSuccess: () => {
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
