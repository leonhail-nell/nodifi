import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { ExpensesSchemaType } from '../../schemas';
import { QueryKeys } from '../../utils';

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
        queryKey: QueryKeys.applications.forms.people.expensesLiving(application ?? '', person ?? ''),
      });
    },
    onError: () => onError?.(),
  });
};
