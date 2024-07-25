import { useHttpClientContext } from '@/providers';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UpdateOwnerOccupiedPropertyRequest = {
  application: string;
  asset: string;
  data: AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType;
};

export const useUpdateOwnerOccupiedProperty = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, asset, data }: UpdateOwnerOccupiedPropertyRequest) =>
      client.patch(`applications/${application}/forms/assets-liabilities/owner-occupied-properties/${asset}`, data),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useOwnerOccupiedProperty'] });
      queryClient.resetQueries({ queryKey: ['useAssetsAndLiabilities'] });
    },
  });
};
