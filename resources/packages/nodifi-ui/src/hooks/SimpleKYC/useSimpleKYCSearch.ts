import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { SimpleKYSearchCData } from '../../types';

export const useSimpleKYCSearch = (searchTerm: string, changed: boolean) => {
  const { client } = useHttpClientContext();

  return useQuery<SimpleKYSearchCData[]>({
    queryKey: ['kyc', 'search', searchTerm],
    queryFn: () => client.post('kyc/search', { searchTerm }),
    enabled: changed,
  });
};
