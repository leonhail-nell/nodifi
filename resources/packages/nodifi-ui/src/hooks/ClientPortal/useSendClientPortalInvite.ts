import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { BankStatementRequestRowSchemaType, SubjectsDocumentRequestFormSchema } from '../../schemas';
import { ValidationErrorResponse } from '../../types';

export type UseSendOrUpdateClientPortalConfigurationType = {
  application: string;
  person: string;
  factFindEnabled: boolean;
  documentCollectionEnabled: boolean;
  individuals: SubjectsDocumentRequestFormSchema[];
  entities: SubjectsDocumentRequestFormSchema[];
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
      documentCollectionEnabled,
      individuals,
      entities,
      bankStatementRequests,
    }: UseSendOrUpdateClientPortalConfigurationType) =>
      clientApi.post(`applications/${application}/enablement/client-portal/send-invite`, {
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
