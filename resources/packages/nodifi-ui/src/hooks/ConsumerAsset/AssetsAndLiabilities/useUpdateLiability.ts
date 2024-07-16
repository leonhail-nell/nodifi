import { useHttpClientContext } from '@/providers';
import { AssetsAndLiabilitiesLiabilityFormSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UpdateLiabilityRequest = {
  application: string;
  liability: string;
  data: AssetsAndLiabilitiesLiabilityFormSchemaType;
};

export const useUpdateLiability = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, liability, data }: UpdateLiabilityRequest) =>
      client.patch(`applications/${application}/forms/assets-liabilities/liabilities/${liability}`, data),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useLiability'] });
      queryClient.resetQueries({ queryKey: ['useAssetsAndLiabilities'] });
    },
  });
};
