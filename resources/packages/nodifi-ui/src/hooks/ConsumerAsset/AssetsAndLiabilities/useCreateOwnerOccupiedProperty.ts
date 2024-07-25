import { useHttpClientContext } from '@/providers';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type CreateAssetWithLiabilityRequest = {
  application: string;
  data: AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType;
};

export const useCreateOwnerOccupiedProperty = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: CreateAssetWithLiabilityRequest) =>
      client.post(`applications/${application}/forms/assets-liabilities/owner-occupied-properties`, data),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useOwnerOccupiedProperty'] });
      queryClient.resetQueries({ queryKey: ['useAssetsAndLiabilities'] });
    },
  });
};
