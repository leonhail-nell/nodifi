import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '../../../schemas';

type UpdateAssetWithLiabilityRequest = {
  application: string;
  asset: string;
  data: AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType;
};

export const useUpdateAssetWithLiability = () => {
  return useMutation({
    mutationFn: ({ application, asset, data }: UpdateAssetWithLiabilityRequest) =>
      clientApi.patch(`applications/${application}/forms/assets-liabilities/assets/${asset}`, data),
  });
};
