import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '../../../schemas';

type CreateAssetWithLiabilityRequest = {
  application: string;
  data: AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType;
};

export const useCreateOwnerOccupiedProperty = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: CreateAssetWithLiabilityRequest) =>
      clientApi.post(`applications/${application}/forms/assets-liabilities/owner-occupied-properties`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'assets-liabilities'] });
    },
  });
};
