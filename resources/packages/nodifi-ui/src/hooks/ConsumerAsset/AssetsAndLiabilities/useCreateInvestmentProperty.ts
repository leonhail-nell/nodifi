import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';

type CreateInvestmentPropertyRequest = {
  application: string;
  data: AssetsAndLiabilitiesPropertyInvestmentFormSchemaType;
};

export const useCreateInvestmentProperty = () => {
  return useMutation({
    mutationFn: ({ application, data }: CreateInvestmentPropertyRequest) =>
      clientApi.post(`applications/${application}/forms/assets-liabilities/investment-properties`, data),
  });
};
