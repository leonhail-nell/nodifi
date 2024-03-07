import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useNode = (nodeId?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.Applications.PersonData & App.Data.Applications.BusinessData>({
    queryKey: ['getEntity', nodeId],
    queryFn: () => client.get(`nodes/${nodeId}`),
    enabled: !!nodeId,
  });
};
