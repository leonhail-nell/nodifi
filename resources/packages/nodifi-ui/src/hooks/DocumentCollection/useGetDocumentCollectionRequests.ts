import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';

export const useGetDocumentCollectionRequests = (application?: string, enabled?: boolean) => {
  return useQuery<App.DocumentCollection.Data.Responses.RecipientData[]>({
    queryKey: ['applications', application, 'enablement', 'document-collection'],
    queryFn: () => clientApi.get(`applications/${application}/enablement/document-collection`),
    enabled: !!application && enabled,
    placeholderData: keepPreviousData,
  });
};
