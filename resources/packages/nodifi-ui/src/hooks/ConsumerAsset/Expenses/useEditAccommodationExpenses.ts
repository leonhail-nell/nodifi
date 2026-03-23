import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { EditAccommodationExpensesFormSchemaType } from '../../../schemas';

type EditAccommodationExpensesRequest = {
  application: string;
  expense: string;
  data: EditAccommodationExpensesFormSchemaType;
};

export const useEditAccommodationExpenses = () => {
  return useMutation({
    mutationKey: ['useEditAccommodationExpenses'],
    mutationFn: ({ application, expense, data }: EditAccommodationExpensesRequest) =>
      clientApi.patch(`applications/${application}/forms/expenses/accommodation/${expense}`, data),
  });
};
