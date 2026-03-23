import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type DeleteAssetRequest = {
  application: string;
  asset: string;
};

export const useDeleteAsset = () => {
  return useMutation({
    mutationFn: ({ application, asset }: DeleteAssetRequest) =>
      clientApi.delete(`applications/${application}/forms/assets-liabilities/assets/${asset}`),
  });
};
