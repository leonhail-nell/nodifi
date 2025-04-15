import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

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
      client.patch(`applications/${application}/forms/incomes/people/${person}/incomes/${income}`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'incomes'] });
    },
  });
};
