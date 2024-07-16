import { useHttpClientContext } from '@/providers';
import { AssetsAndLiabilitiesAssetFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UpdateAssetRequest = {
  application: string;
  asset: string;
  data: AssetsAndLiabilitiesAssetFormSchemaType;
};

export const useUpdateAsset = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, asset, data }: UpdateAssetRequest) =>
      client.patch(`applications/${application}/forms/assets-liabilities/assets/${asset}`, data),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useAsset'] });
      queryClient.resetQueries({ queryKey: ['useAssetsAndLiabilities'] });
    },
  });
};
