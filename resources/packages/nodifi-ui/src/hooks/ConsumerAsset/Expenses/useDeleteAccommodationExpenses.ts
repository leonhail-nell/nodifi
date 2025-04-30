import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeleteAccommodationExpensesRequest = {
  application: string;
  expense: string;
};

export const useDeleteAccommodationExpenses = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteAccommodationExpenses'],
    mutationFn: ({ application, expense }: DeleteAccommodationExpensesRequest) =>
      clientApi.delete(`applications/${application}/forms/expenses/accommodation/${expense}`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
