import { clientApi } from '@nodifi/client-api';
import { EnumsApplicationsRoleType } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { DocumentCollectionRequestsFormSchemaType } from '../../schemas';
import { ValidationErrorResponse } from '../../types';

interface CreateDocumentCollectionRequests {
  application?: string;
  data: DocumentCollectionRequestsFormSchemaType;
}

const transformRequest = (data: DocumentCollectionRequestsFormSchemaType) => {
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
  };
};

export const useCreateDocumentCollectionRequests = () => {
  const queryClient = useQueryClient();
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, CreateDocumentCollectionRequests>({
    mutationFn: ({ application, data }: CreateDocumentCollectionRequests) =>
      clientApi.post(`applications/${application}/enablement/document-collection`, transformRequest(data)),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'enablement', 'document-collection'] });

      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'client-portal', 'configuration'],
      });
    },
  });
};
