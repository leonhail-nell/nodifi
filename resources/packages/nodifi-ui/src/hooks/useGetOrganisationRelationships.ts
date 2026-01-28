import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetOrganisationRelationships = (organisation: string, options?: { throwOnError: boolean }) => {
  return useQuery<App.Crm.Data.Responses.RelationshipsData>({
    queryKey: ['organisations', organisation, 'relationships'],
    queryFn: () => clientApi.get(`organisations/${organisation}/relationships`),
    enabled: !!organisation,
    ...options,
  });
};
