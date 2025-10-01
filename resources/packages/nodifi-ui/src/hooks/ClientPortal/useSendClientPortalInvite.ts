import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { BankStatementRequestRowSchemaType } from '../../schemas';
import { ValidationErrorResponse } from '../../types';

export type UseSendOrUpdateClientPortalConfigurationType = {
  application: string;
  person: string;
  factFindEnabled: boolean;
  bankStatementRequests: BankStatementRequestRowSchemaType[];
};

export const useSendClientPortalInvite = () => {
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
      bankStatementRequests,
    }: UseSendOrUpdateClientPortalConfigurationType) =>
      clientApi.post(`applications/${application}/enablement/client-portal/send-invite`, {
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
