import { SimpleKYCData, SimpleKYCResponseMeta } from '@/pages/SimpleKYC';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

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
    queryKey: ['getSimpleKYC'],
    queryFn: () => client.get('kyc', query),
    refetchInterval: 20000,
  });
};
