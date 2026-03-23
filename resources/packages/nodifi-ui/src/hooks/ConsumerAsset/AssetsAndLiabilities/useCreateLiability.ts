import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AssetsAndLiabilitiesLiabilityFormSchemaType } from '../../../schemas';

type CreateLiabilityRequest = {
  application: string;
  data: AssetsAndLiabilitiesLiabilityFormSchemaType;
};

export const useCreateLiability = () => {
  return useMutation({
    mutationFn: ({ application, data }: CreateLiabilityRequest) =>
      clientApi.post(`applications/${application}/forms/assets-liabilities/liabilities`, data),
  });
};
