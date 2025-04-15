import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

type DeleteAccommodationExpensesRequest = {
  application: string;
  expense: string;
};

export const useDeleteAccommodationExpenses = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteAccommodationExpenses'],
    mutationFn: ({ application, expense }: DeleteAccommodationExpensesRequest) =>
      client.delete(`applications/${application}/forms/expenses/accommodation/${expense}`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
