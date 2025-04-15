import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';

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
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
