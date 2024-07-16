import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeleteAssetRequest = {
  application: string;
  asset: string;
};

export const useDeleteAsset = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, asset }: DeleteAssetRequest) =>
      client.delete(`applications/${application}/forms/assets-liabilities/assets/${asset}`),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useAssets'] });
      queryClient.resetQueries({ queryKey: ['useAssetsAndLiabilities'] });
    },
  });
};
