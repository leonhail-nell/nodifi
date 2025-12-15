import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetIndividualDocuments = (individual?: string, options?: { useErrorBoundary?: boolean }) => {
  return useQuery<App.Crm.Data.Responses.FolderData>({
    queryKey: ['individuals', individual, 'documents'],
    queryFn: () => clientApi.get(`individuals/${individual}/documents`),
    refetchInterval: 20000,
    enabled: !!individual,
    ...options,
  });
};
