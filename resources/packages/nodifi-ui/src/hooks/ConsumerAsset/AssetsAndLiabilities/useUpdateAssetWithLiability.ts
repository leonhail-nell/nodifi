import { useHttpClientContext } from '@/providers';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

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
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useAssetWithLiability'] });
      queryClient.resetQueries({ queryKey: ['useAssetsAndLiabilities'] });
    },
  });
};
