import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../../types';
import { UseSendOrUpdateClientPortalConfigurationType } from './useSendClientPortalInvite';

export const useUpdateClientPortalConfiguration = () => {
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
  });
};
