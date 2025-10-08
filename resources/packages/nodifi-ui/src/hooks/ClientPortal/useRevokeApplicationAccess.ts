import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseRevokeApplicationAccessType = {
  application: string;
  personId: string;
};

export const useRevokeApplicationAccess = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, personId }: UseRevokeApplicationAccessType) =>
      clientApi.post(`applications/${application}/enablement/client-portal/revoke`, { person: personId }),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.enablement.clientPortal(application),
      });
    },
  });
};
