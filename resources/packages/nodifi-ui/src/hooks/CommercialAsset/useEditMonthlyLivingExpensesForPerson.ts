import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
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
  const queryClient = useQueryClient();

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
    onSuccess: (_, { application, person }) => {
      onSuccess?.();

      queryClient.resetQueries({
        queryKey: queryKeys.applications.forms.people.expensesLiving(application ?? '', person ?? ''),
      });
    },
    onError: () => onError?.(),
  });
};
