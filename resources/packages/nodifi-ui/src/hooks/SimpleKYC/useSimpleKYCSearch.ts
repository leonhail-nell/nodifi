import { SimpleKYSearchCData } from '@/pages/SimpleKYC';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useSimpleKYCSearch = (searchTerm: string, changed: boolean) => {
  const { client } = useHttpClientContext();
  return useQuery<SimpleKYSearchCData[]>({
    queryKey: ['searchSimpleKYC', searchTerm],
    queryFn: () => client.post('kyc/search', { searchTerm }),
    enabled: changed,
  });
};
