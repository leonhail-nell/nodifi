import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { AssetsAndLiabilitiesLiabilityFormSchemaType } from '../../../schemas';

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
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
