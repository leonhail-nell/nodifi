import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeleteAssetRequest = {
  application: string;
  asset: string;
};

export const useDeleteAsset = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, asset }: DeleteAssetRequest) =>
      clientApi.delete(`applications/${application}/forms/assets-liabilities/assets/${asset}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.assetAndLiabilities.all(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.expenses.living(application) });
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.people.all(application) });
    },
  });
};
