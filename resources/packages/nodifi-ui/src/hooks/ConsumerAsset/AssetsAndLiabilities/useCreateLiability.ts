import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AssetsAndLiabilitiesLiabilityFormSchemaType } from '../../../schemas';

type CreateLiabilityRequest = {
  application: string;
  data: AssetsAndLiabilitiesLiabilityFormSchemaType;
};

export const useCreateLiability = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: CreateLiabilityRequest) =>
      clientApi.post(`applications/${application}/forms/assets-liabilities/liabilities`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
