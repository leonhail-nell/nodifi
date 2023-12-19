import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

interface UserConnectorsQuery {
  [query: string]: number | undefined;
}

export interface UserConnectorsData {
  id: string | number;
  type: string;
  'owner-user-id': string | number;
}

export interface UserConnectorsResponse {
  data: UserConnectorsData[];
}

export const useUserConnectors = (query: UserConnectorsQuery) => {
  const { client } = useHttpClientContext();
  const hasQuery = !!query?.['users[]'];
  return useQuery<UserConnectorsResponse>({
    queryKey: ['getUserConnectors'],
    queryFn: () => client.get('connectors', query),
    enabled: hasQuery,
  });
};
