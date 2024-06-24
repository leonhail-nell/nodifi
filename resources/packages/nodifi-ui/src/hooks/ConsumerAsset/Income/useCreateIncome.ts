import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

type CreateIncomeRequest = {
  application: string;
  person: string;
  data: unknown;
};

export const useCreateIncome = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useCreateIncome'],
    mutationFn: ({ application, person, data }: CreateIncomeRequest) =>
      client.patch(`applications/${application}/forms/incomes/${person}`, data),
  });
};
