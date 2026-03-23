import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../../types';

interface RevokeDocumentCollectionRequests {
  application: string;
  documentCollectionRequest: string;
}

export const useRevokeDocumentCollectionRequests = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, RevokeDocumentCollectionRequests>({
    mutationFn: ({ application, documentCollectionRequest }: RevokeDocumentCollectionRequests) =>
      clientApi.post(`applications/${application}/enablement/document-collection/${documentCollectionRequest}/revoke`),
  });
};
