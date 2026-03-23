import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';

type UpdateInvestmentPropertyRequest = {
  application: string;
  asset: string;
  data: AssetsAndLiabilitiesPropertyInvestmentFormSchemaType;
};

export const useUpdateInvestmentProperty = () => {
  return useMutation({
    mutationFn: ({ application, asset, data }: UpdateInvestmentPropertyRequest) =>
      clientApi.patch(`applications/${application}/forms/assets-liabilities/investment-properties/${asset}`, data),
  });
};
