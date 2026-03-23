import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AssetsAndLiabilitiesLiabilityFormSchemaType } from '../../../schemas';

type UpdateLiabilityRequest = {
  application: string;
  liability: string;
  data: AssetsAndLiabilitiesLiabilityFormSchemaType;
};

export const useUpdateLiability = () => {
  return useMutation({
    mutationFn: ({ application, liability, data }: UpdateLiabilityRequest) =>
      clientApi.patch(`applications/${application}/forms/assets-liabilities/liabilities/${liability}`, data),
  });
};
