import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';

type UpdateInvestmentPropertyRequest = {
  application: string;
  asset: string;
  data: AssetsAndLiabilitiesPropertyInvestmentFormSchemaType;
};

export const useUpdateInvestmentProperty = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, asset, data }: UpdateInvestmentPropertyRequest) =>
      clientApi.patch(`applications/${application}/forms/assets-liabilities/investment-properties/${asset}`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
