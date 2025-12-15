import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetOrganisationDocuments = (organisation?: string, options?: { useErrorBoundary?: boolean }) => {
  return useQuery<App.Crm.Data.Responses.FolderData>({
    queryKey: ['organisations', organisation, 'documents'],
    queryFn: () => clientApi.get(`organisations/${organisation}/documents`),
    refetchInterval: 20000,
    enabled: !!organisation,
    ...options,
  });
};
