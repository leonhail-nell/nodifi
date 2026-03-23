import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type DeleteLiabilityRequest = {
  application: string;
  liability: string;
};

export const useDeleteLiability = () => {
  return useMutation({
    mutationFn: ({ application, liability }: DeleteLiabilityRequest) =>
      clientApi.delete(`applications/${application}/forms/assets-liabilities/liabilities/${liability}`),
  });
};
