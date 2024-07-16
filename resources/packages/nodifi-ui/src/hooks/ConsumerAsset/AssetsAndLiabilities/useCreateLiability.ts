import { useHttpClientContext } from '@/providers';
import { AssetsAndLiabilitiesLiabilityFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type CreateLiabilityRequest = {
  application: string;
  data: AssetsAndLiabilitiesLiabilityFormSchemaType;
};

export const useCreateLiability = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: CreateLiabilityRequest) =>
      client.post(`applications/${application}/forms/assets-liabilities/liabilities`, data),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useLiability'] });
      queryClient.resetQueries({ queryKey: ['useAssetsAndLiabilities'] });
    },
  });
};
