import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetEntityStructure = (organisation: string) => {
  return useQuery<App.Crm.Organisations.Data.Responses.TreeData>({
    queryKey: ['organisations', organisation, 'entity-structure'],
    queryFn: () => clientApi.get(`organisations/${organisation}/entity-structure`),
    enabled: !!organisation,
  });
};
