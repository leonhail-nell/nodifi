import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '../../../schemas';

type UpdateAssetWithLiabilityRequest = {
  application: string;
  asset: string;
  data: AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType;
};

export const useUpdateAssetWithLiability = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, asset, data }: UpdateAssetWithLiabilityRequest) =>
      clientApi.patch(`applications/${application}/forms/assets-liabilities/assets/${asset}`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
