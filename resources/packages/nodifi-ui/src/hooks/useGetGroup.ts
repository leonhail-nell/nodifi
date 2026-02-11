import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useGetGroup = (group?: string, enabled?: boolean) => {
  return useQuery<App.Crm.Collections.Data.Responses.CollectionData>({
    queryKey: ['groups', group],
    queryFn: () => clientApi.get(`groups/${group}`),
    enabled: !!group && enabled,
  });
};
