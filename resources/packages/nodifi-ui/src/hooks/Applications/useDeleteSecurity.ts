import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type DeleteSecurityRequest = {
  application: string;
  security: string;
};

export const useDeleteSecurity = () => {
  return useMutation({
    mutationFn: ({ application, security }: DeleteSecurityRequest) =>
      clientApi.delete(`applications/${application}/enablement/securities/${security}`),
  });
};
