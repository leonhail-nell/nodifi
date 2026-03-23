import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type DeleteAccommodationExpensesRequest = {
  application: string;
  expense: string;
};

export const useDeleteAccommodationExpenses = () => {
  return useMutation({
    mutationKey: ['useDeleteAccommodationExpenses'],
    mutationFn: ({ application, expense }: DeleteAccommodationExpensesRequest) =>
      clientApi.delete(`applications/${application}/forms/expenses/accommodation/${expense}`),
  });
};
