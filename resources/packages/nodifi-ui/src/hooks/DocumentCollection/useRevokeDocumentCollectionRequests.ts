import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../../types';

interface RevokeDocumentCollectionRequests {
  application: string;
  documentCollectionRequest: string;
}

export const useRevokeDocumentCollectionRequests = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, RevokeDocumentCollectionRequests>({
    mutationFn: ({ application, documentCollectionRequest }: RevokeDocumentCollectionRequests) =>
      clientApi.post(`applications/${application}/enablement/document-collection/${documentCollectionRequest}/revoke`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'enablement', 'document-collection'] });
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'enablement', 'client-portal', 'configuration'],
      });
    },
  });
};
