import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AssetsAndLiabilitiesAssetFormSchemaType } from '../../../schemas';

type UpdateAssetRequest = {
  application: string;
  asset: string;
  data: AssetsAndLiabilitiesAssetFormSchemaType;
};

export const useUpdateAsset = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, asset, data }: UpdateAssetRequest) =>
      clientApi.patch(`applications/${application}/forms/assets-liabilities/assets/${asset}`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
