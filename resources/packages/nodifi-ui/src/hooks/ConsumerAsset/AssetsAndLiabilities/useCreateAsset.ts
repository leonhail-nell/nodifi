import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AssetsAndLiabilitiesAssetFormSchemaType } from '../../../schemas';

type CreateAssetRequest = {
  application: string;
  data: AssetsAndLiabilitiesAssetFormSchemaType;
};

export const useCreateAsset = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: CreateAssetRequest) =>
      clientApi.post(`applications/${application}/forms/assets-liabilities/assets`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
