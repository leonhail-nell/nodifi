import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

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
      client.post(`applications/${application}/forms/incomes/people/${person}/incomes`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'incomes'] });
    },
  });
};
