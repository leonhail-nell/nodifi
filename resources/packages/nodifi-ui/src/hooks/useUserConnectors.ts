import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

interface UserConnectorsQuery {
  [query: string]: string | undefined;
}

export interface UserConnectorsData {
  id: string;
  type: string;
  'owner-user-id': string;
}

export interface UserConnectorsResponse {
  data: UserConnectorsData[];
}

export const useUserConnectors = (query: UserConnectorsQuery) => {
  const { client } = useHttpClientContext();
  const hasQuery = !!query?.['users[]'];

  return useQuery<UserConnectorsResponse>({
    queryKey: ['connectors', query],
    queryFn: () => client.get('connectors', query),
    enabled: hasQuery,
  });
};
