import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeleteIncomeRequest = {
  application: string;
  person: string;
  income: string;
};

export const useDeleteIncome = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, person, income }: DeleteIncomeRequest) =>
      clientApi.delete(`applications/${application}/forms/incomes/people/${person}/incomes/${income}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'incomes'] });
    },
  });
};
