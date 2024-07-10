import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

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
      client.delete(`applications/${application}/forms/incomes/applicants/${person}/incomes/${income}`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useIncome'] });
      queryClient.invalidateQueries({ queryKey: ['useIncomes'] });
    },
  });
};
