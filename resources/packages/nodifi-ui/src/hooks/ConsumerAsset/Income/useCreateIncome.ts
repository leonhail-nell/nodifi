import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type CreateIncomeRequest = {
  application: string;
  person: string;
  data: unknown;
};

export const useCreateIncome = () => {
  return useMutation({
    mutationKey: ['useCreateIncome'],
    mutationFn: ({ application, person, data }: CreateIncomeRequest) =>
      clientApi.post(`applications/${application}/forms/incomes/people/${person}/incomes`, data),
  });
};
