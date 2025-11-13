import { clientApi } from '@nodifi/client-api';
import { EnumsApplicationsRoleType } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { DocumentCollectionRequestsFormSchemaType } from '../../schemas';
import { ValidationErrorResponse } from '../../types';

interface UpdateDocumentCollectionRequests {
  application: string;
  documentCollectionRequest: string;
  data: Pick<DocumentCollectionRequestsFormSchemaType, 'recipient' | 'sendToPhone' | 'isExternal' | 'subjects'> & {
    notifyRecipient?: boolean;
  };
}

const transformRequest = (data: UpdateDocumentCollectionRequests['data']) => {
  return {
    recipient: data.recipient,
    isExternal: data.isExternal,
    sendToPhone: data.sendToPhone,
    individuals: data.subjects.filter(
      (subject) => subject.type === EnumsApplicationsRoleType.Person && subject.requestedDocuments.length > 0
    ),
    entities: data.subjects.filter(
      (subject) => subject.type === EnumsApplicationsRoleType.Business && subject.requestedDocuments.length > 0
    ),
    notifyRecipient: data.notifyRecipient,
  };
};

export const useUpdateDocumentCollectionRequests = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UpdateDocumentCollectionRequests>({
    mutationFn: ({ application, documentCollectionRequest, data }: UpdateDocumentCollectionRequests) =>
      clientApi.patch(
        `applications/${application}/enablement/document-collection/${documentCollectionRequest}`,
        transformRequest(data)
      ),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'enablement', 'document-collection'] });

      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'client-portal', 'configuration'],
      });
    },
  });
};
