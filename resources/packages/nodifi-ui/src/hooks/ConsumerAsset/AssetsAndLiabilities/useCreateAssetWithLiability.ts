import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '../../../schemas';

type CreateAssetWithLiabilityRequest = {
  application: string;
  data: AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType;
};

export const useCreateAssetWithLiability = () => {
  return useMutation({
    mutationFn: ({ application, data }: CreateAssetWithLiabilityRequest) =>
      clientApi.post(`applications/${application}/forms/assets-liabilities/assets`, data),
  });
};
