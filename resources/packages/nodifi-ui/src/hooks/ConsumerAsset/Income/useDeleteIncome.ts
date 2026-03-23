import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type DeleteIncomeRequest = {
  application: string;
  person: string;
  income: string;
};

export const useDeleteIncome = () => {
  return useMutation({
    mutationFn: ({ application, person, income }: DeleteIncomeRequest) =>
      clientApi.delete(`applications/${application}/forms/incomes/people/${person}/incomes/${income}`),
  });
};
