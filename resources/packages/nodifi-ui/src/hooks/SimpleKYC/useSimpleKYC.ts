import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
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
  return useQuery<SimpleKYCResponse>({
    queryKey: ['kyc', query],
    queryFn: () => clientApi.get('kyc', query),
    refetchInterval: 20000,
  });
};
