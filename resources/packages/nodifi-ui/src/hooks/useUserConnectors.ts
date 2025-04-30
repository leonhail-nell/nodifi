import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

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
  const hasQuery = !!query?.['users[]'];

  return useQuery<UserConnectorsResponse>({
    queryKey: ['connectors', query],
    queryFn: () => clientApi.get('connectors', query),
    enabled: hasQuery,
  });
};
