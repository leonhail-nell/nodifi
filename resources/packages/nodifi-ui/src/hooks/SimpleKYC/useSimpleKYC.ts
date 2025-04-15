import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { SimpleKYCData, SimpleKYCResponseMeta } from '../../types';

export interface SimpleKYCQuery {
  [query: string]: string | number;
}

export interface SimpleKYCResponse {
  data: SimpleKYCData[];
  links: unknown;
  meta: SimpleKYCResponseMeta;
}

export const useSimpleKYC = (query: SimpleKYCQuery) => {
  const { client } = useHttpClientContext();

  return useQuery<SimpleKYCResponse>({
    queryKey: ['kyc', query],
    queryFn: () => client.get('kyc', query),
    refetchInterval: 20000,
  });
};
