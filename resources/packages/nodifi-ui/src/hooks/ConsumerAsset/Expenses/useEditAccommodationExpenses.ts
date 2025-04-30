import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditAccommodationExpensesFormSchemaType } from '../../../schemas';

type EditAccommodationExpensesRequest = {
  application: string;
  expense: string;
  data: EditAccommodationExpensesFormSchemaType;
};

export const useEditAccommodationExpenses = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useEditAccommodationExpenses'],
    mutationFn: ({ application, expense, data }: EditAccommodationExpensesRequest) =>
      clientApi.patch(`applications/${application}/forms/expenses/accommodation/${expense}`, data),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
  });
};
