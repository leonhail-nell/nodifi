import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { QueryKeys } from '../../utils';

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
        queryKey: QueryKeys.applications.enablement.clientPortal(application),
      });
    },
  });
};
