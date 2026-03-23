import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '../../../schemas';

type UpdateOwnerOccupiedPropertyRequest = {
  application: string;
  asset: string;
  data: AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType;
};

export const useUpdateOwnerOccupiedProperty = () => {
  return useMutation({
    mutationFn: ({ application, asset, data }: UpdateOwnerOccupiedPropertyRequest) =>
      clientApi.patch(`applications/${application}/forms/assets-liabilities/owner-occupied-properties/${asset}`, data),
  });
};
