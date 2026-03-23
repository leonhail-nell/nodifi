import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AssetsAndLiabilitiesAssetFormSchemaType } from '../../../schemas';

type CreateAssetRequest = {
  application: string;
  data: AssetsAndLiabilitiesAssetFormSchemaType;
};

export const useCreateAsset = () => {
  return useMutation({
    mutationFn: ({ application, data }: CreateAssetRequest) =>
      clientApi.post(`applications/${application}/forms/assets-liabilities/assets`, data),
  });
};
