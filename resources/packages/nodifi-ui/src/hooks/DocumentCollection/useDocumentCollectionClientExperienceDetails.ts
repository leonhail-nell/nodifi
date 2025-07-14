import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useDocumentCollectionClientExperienceDetails = (
  hashId?: string,
  options?: { useErrorBoundary: boolean }
) => {
  return useQuery<App.DocumentCollection.Data.Responses.ClientExperienceDetailsData>({
    queryKey: ['document-collection', hashId, 'details'],
    queryFn: () => {
      return clientApi.get(`document-collection/${hashId}/details`);
    },
    enabled: !!hashId,
    ...options,
  });
};
