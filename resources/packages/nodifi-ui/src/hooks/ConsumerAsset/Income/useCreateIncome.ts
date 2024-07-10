import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type CreateIncomeRequest = {
  application: string;
  person: string;
  data: unknown;
};

export const useCreateIncome = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useCreateIncome'],
    mutationFn: ({ application, person, data }: CreateIncomeRequest) =>
      client.post(`applications/${application}/forms/incomes/applicants/${person}/incomes`, data),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['useIncomes'] }),
  });
};
