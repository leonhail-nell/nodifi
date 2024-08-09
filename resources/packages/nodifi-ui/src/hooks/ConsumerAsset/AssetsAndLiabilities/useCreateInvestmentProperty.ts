import { useHttpClientContext } from '@/providers';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type CreateInvestmentPropertyRequest = {
  application: string;
  data: AssetsAndLiabilitiesPropertyInvestmentFormSchemaType;
};

export const useCreateInvestmentProperty = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: CreateInvestmentPropertyRequest) =>
      client.post(`applications/${application}/forms/assets-liabilities/investment-properties`, data),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useInvestmentProperty'] });
      queryClient.resetQueries({ queryKey: ['useAssetsAndLiabilities'] });
      queryClient.resetQueries({ queryKey: ['useIncome'] });
      queryClient.resetQueries({ queryKey: ['useIncomes'] });
    },
  });
};
