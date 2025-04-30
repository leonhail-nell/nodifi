import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AssetsAndLiabilitiesLiabilityFormSchemaType } from '../../../schemas';

type UpdateLiabilityRequest = {
  application: string;
  liability: string;
  data: AssetsAndLiabilitiesLiabilityFormSchemaType;
};

export const useUpdateLiability = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, liability, data }: UpdateLiabilityRequest) =>
      clientApi.patch(`applications/${application}/forms/assets-liabilities/liabilities/${liability}`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
