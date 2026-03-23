import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type DeletePolicyRequest = {
  application: string;
  policy: string;
};

export const useDeletePolicy = () => {
  return useMutation({
    mutationFn: ({ application, policy }: DeletePolicyRequest) =>
      clientApi.delete(`applications/${application}/enablement/policies/${policy}`),
  });
};
