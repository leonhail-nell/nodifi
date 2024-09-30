import { useHttpClientContext } from '@/providers';
import { EditAccommodationExpensesFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type EditAccommodationExpensesRequest = {
  application: string;
  expense: string;
  data: EditAccommodationExpensesFormSchemaType;
};

export const useEditAccommodationExpenses = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEditAccommodationExpenses'],
    mutationFn: ({ application, expense, data }: EditAccommodationExpensesRequest) =>
      client.patch(`applications/${application}/forms/expenses/accommodation/${expense}`, data),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useAccommodationExpenses'] });
      queryClient.resetQueries({ queryKey: ['useAccommodationExpensesForPerson'] });
      queryClient.resetQueries({ queryKey: ['useAddress'] });
      queryClient.resetQueries({ queryKey: ['usePersonAddresses'] });
    },
  });
};
