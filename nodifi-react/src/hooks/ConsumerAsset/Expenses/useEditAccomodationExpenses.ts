import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type EditAccommodationExpensesRequest = {
  application: string;
  expense: string;
  data: {
    kind: string;
    paymentAmount: string;
    paymentFrequency: string;
    people: string[];
  };
};

export const useEditAccommodationExpenses = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEditAccommodationExpenses'],
    mutationFn: ({ application, expense, data }: EditAccommodationExpensesRequest) =>
      client.patch(`applications/${application}/forms/expenses/accommodation/${expense}`, data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['useMonthlyLivingExpenses'] });
    },
  });
};
