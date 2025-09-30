import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { UseSendOrUpdateClientPortalConfigurationType } from './useSendClientPortalInvite';

export const useUpdateClientPortalConfiguration = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      person,
      factFindEnabled,
      bankStatementRequests,
    }: UseSendOrUpdateClientPortalConfigurationType) =>
      clientApi.patch(`applications/${application}/enablement/client-portal/configuration/update`, {
        personId: person,
        factFindEnabled,
        bankStatementRequests,
      }),
    onSuccess: (_, { application, person }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'details'],
      });
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'client-portal', 'people'],
      });
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'client-portal', 'configuration', person],
      });
    },
  });
};
