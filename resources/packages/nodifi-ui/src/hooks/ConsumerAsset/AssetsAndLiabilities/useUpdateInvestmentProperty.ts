import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';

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
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
