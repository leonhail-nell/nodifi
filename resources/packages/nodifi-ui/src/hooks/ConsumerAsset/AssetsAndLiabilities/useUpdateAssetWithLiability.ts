import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '../../../schemas';

type UpdateAssetWithLiabilityRequest = {
  application: string;
  asset: string;
  data: AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType;
};

export const useUpdateAssetWithLiability = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, asset, data }: UpdateAssetWithLiabilityRequest) =>
      client.patch(`applications/${application}/forms/assets-liabilities/assets/${asset}`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
