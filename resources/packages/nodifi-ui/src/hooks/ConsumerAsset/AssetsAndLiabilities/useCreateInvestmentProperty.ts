import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';

type CreateInvestmentPropertyRequest = {
  application: string;
  data: AssetsAndLiabilitiesPropertyInvestmentFormSchemaType;
};

export const useCreateInvestmentProperty = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: CreateInvestmentPropertyRequest) =>
      clientApi.post(`applications/${application}/forms/assets-liabilities/investment-properties`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
