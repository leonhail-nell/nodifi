import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { SimpleKYSearchCData } from '../../types';

export const useSimpleKYCSearch = (searchTerm: string, changed: boolean) => {
  return useQuery<SimpleKYSearchCData[]>({
    queryKey: ['kyc', 'search', searchTerm],
    queryFn: () => clientApi.post('kyc/search', { searchTerm }),
    enabled: changed,
  });
};
