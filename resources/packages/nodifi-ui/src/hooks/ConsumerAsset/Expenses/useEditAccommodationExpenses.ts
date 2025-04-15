import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { EditAccommodationExpensesFormSchemaType } from '../../../schemas';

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
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
