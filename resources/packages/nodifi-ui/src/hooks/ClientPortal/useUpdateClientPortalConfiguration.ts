import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../../types';
import { UseSendOrUpdateClientPortalConfigurationType } from './useSendClientPortalInvite';

export const useUpdateClientPortalConfiguration = () => {
  const queryClient = useQueryClient();

  return useMutation<
    App.ClientPortal.Data.Responses.ClientPortalConfigurationData,
    AxiosError<ValidationErrorResponse>,
    UseSendOrUpdateClientPortalConfigurationType
  >({
    mutationFn: ({
      application,
      person,
      factFindEnabled,
      documentCollectionEnabled,
      individuals,
      entities,
      bankStatementRequests,
    }: UseSendOrUpdateClientPortalConfigurationType) =>
      clientApi.patch(`applications/${application}/enablement/client-portal/configuration/update`, {
        personId: person,
        factFindEnabled,
        documentCollectionEnabled,
        individuals,
        entities,
        bankStatementRequests,
      }),
    onSuccess: (_, { application, person }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'details'],
      });
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'document-collection'],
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
