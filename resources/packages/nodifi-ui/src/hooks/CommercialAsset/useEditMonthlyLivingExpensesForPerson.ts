import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { ExpensesSchemaType } from '../../schemas';

type EditMonthlyLivingExpensesRequest = {
  application: string;
  person: string;
  data: ExpensesSchemaType;
};

type UseEditMonthlyLivingExpenses = {
  onSuccess?: () => void;
  onError?: () => void;
};

export const useEditMonthlyLivingExpensesForPerson = ({ onSuccess, onError }: UseEditMonthlyLivingExpenses = {}) => {
  return useMutation({
    mutationKey: ['useEditMonthlyLivingExpensesForPerson'],
    mutationFn: ({ application, person, data }: EditMonthlyLivingExpensesRequest) => {
      return clientApi.patch(`applications/${application}/forms/people/${person}/expenses/living`, {
        ...data.propertyExpenses,
        ...data.utilitiesAndCommunications,
        ...data.insurances,
        ...data.education,
        ...data.vehicleRunningCosts,
        ...data.otherGeneralLiving,
      });
    },
    onSuccess: () => {
      onSuccess?.();
    },
    onError: () => onError?.(),
  });
};
