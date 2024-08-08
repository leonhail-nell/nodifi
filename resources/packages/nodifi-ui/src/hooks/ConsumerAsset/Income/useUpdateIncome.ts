import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UpdateIncomeRequest = {
  application: string;
  person: string;
  income: string;
  data: unknown;
};

export const useUpdateIncome = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useCreateIncome'],
    mutationFn: ({ application, person, income, data }: UpdateIncomeRequest) =>
      client.patch(`applications/${application}/forms/incomes/applicants/${person}/incomes/${income}`, data),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useIncome'] });
      queryClient.resetQueries({ queryKey: ['useIncomes'] });
      queryClient.resetQueries({ queryKey: ['useInvestmentProperty'] });
      queryClient.resetQueries({ queryKey: ['useAssetsAndLiabilities'] });
    },
  });
};
