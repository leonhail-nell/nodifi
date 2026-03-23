import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type UpdateIncomeRequest = {
  application: string;
  person: string;
  income: string;
  data: unknown;
};

export const useUpdateIncome = () => {
  return useMutation({
    mutationKey: ['useCreateIncome'],
    mutationFn: ({ application, person, income, data }: UpdateIncomeRequest) =>
      clientApi.patch(`applications/${application}/forms/incomes/people/${person}/incomes/${income}`, data),
  });
};
