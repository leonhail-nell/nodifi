import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ExpensesSchemaType } from '../../schemas';
import { ValidationErrorResponse } from '../../types';

type EditPreferencesAndPrioritiesRequest = {
  application: string;
  person?: string;
  data: ExpensesSchemaType;
};

export const useEditBankStatementMonthlyLivingExpenses = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, EditPreferencesAndPrioritiesRequest>({
    mutationFn: ({ application, data }: EditPreferencesAndPrioritiesRequest) =>
      clientApi.patch(`applications/${application}/forms/expenses/living`, {
        ...data.propertyExpenses,
        ...data.utilitiesAndCommunications,
        ...data.insurances,
        ...data.education,
        ...data.vehicleRunningCosts,
        ...data.otherGeneralLiving,
      }),
    onSuccess: (_, { application, person }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'expenses', 'living'] });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.people.expensesLiving(application, person ?? ''),
      });
    },
  });
};
