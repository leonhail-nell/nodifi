import { useHttpClientContext } from '@/providers';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UpdateInvestmentPropertyRequest = {
  application: string;
  asset: string;
  data: AssetsAndLiabilitiesPropertyInvestmentFormSchemaType;
};

export const useUpdateInvestmentProperty = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, asset, data }: UpdateInvestmentPropertyRequest) =>
      client.patch(`applications/${application}/forms/assets-liabilities/investment-properties/${asset}`, data),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useInvestmentProperty'] });
      queryClient.resetQueries({ queryKey: ['useAssetsAndLiabilities'] });
      queryClient.resetQueries({ queryKey: ['useIncome'] });
      queryClient.resetQueries({ queryKey: ['useIncomes'] });
    },
  });
};
