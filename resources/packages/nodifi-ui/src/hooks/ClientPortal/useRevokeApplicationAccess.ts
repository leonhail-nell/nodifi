import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type UseRevokeApplicationAccessType = {
  application: string;
  personId: string;
};

export const useRevokeApplicationAccess = () => {
  return useMutation({
    mutationFn: ({ application, personId }: UseRevokeApplicationAccessType) =>
      clientApi.post(`applications/${application}/enablement/client-portal/revoke`, { person: personId }),
  });
};
