import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '../../../schemas';

type CreateAssetWithLiabilityRequest = {
  application: string;
  data: AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType;
};

export const useCreateAssetWithLiability = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, data }: CreateAssetWithLiabilityRequest) =>
      clientApi.post(`applications/${application}/forms/assets-liabilities/assets`, data),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.assetAndLiabilities.all(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.expenses.living(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.people.all(application) });
    },
  });
};
