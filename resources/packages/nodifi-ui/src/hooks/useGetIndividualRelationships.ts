import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetIndividualRelationships = (individual: string, options?: { throwOnError: boolean }) => {
  return useQuery<App.Crm.Data.Responses.RelationshipsData>({
    queryKey: ['individuals', individual, 'relationships'],
    queryFn: () => clientApi.get(`individuals/${individual}/relationships`),
    enabled: !!individual,
    ...options,
  });
};
