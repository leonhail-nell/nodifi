import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';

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
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
