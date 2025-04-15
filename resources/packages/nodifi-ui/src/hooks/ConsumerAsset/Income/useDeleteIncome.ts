import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

type DeleteIncomeRequest = {
  application: string;
  person: string;
  income: string;
};

export const useDeleteIncome = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, person, income }: DeleteIncomeRequest) =>
      client.delete(`applications/${application}/forms/incomes/people/${person}/incomes/${income}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'incomes'] });
    },
  });
};
