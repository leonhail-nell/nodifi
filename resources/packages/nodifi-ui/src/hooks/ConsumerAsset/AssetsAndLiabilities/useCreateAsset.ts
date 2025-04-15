import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AssetsAndLiabilitiesAssetFormSchemaType } from '../../../schemas';

type CreateAssetRequest = {
  application: string;
  data: AssetsAndLiabilitiesAssetFormSchemaType;
};

export const useCreateAsset = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: CreateAssetRequest) =>
      client.post(`applications/${application}/forms/assets-liabilities/assets`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
