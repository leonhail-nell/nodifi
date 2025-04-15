import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AssetsAndLiabilitiesAssetFormSchemaType } from '../../../schemas';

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
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
