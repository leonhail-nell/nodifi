import { useHttpClientContext } from '@/providers';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type CreateAssetWithLiabilityRequest = {
  application: string;
  data: AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType;
};

export const useCreateAssetWithLiability = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: CreateAssetWithLiabilityRequest) =>
      client.post(`applications/${application}/forms/assets-liabilities/assets`, data),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useAssetWithLiability'] });
      queryClient.resetQueries({ queryKey: ['useAssetsAndLiabilities'] });
    },
  });
};
