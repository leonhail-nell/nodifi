import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '../../../schemas';

type CreateAssetWithLiabilityRequest = {
  application: string;
  data: AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType;
};

export const useCreateOwnerOccupiedProperty = () => {
  return useMutation({
    mutationFn: ({ application, data }: CreateAssetWithLiabilityRequest) =>
      clientApi.post(`applications/${application}/forms/assets-liabilities/owner-occupied-properties`, data),
  });
};
