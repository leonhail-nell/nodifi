import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetGroup = (group?: string) => {
  return useQuery<App.Crm.Collections.Data.Responses.CollectionData>({
    queryKey: ['groups', group, 'overview'],
    queryFn: () => clientApi.get(`groups/${group}`),
  });
};
