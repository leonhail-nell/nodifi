import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAbnSearch = (searchTerm?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Nodifi.Abr.Data.BusinessEntity[]>({
    queryKey: ['abr', 'search', 'abn', searchTerm],
    queryFn: () => {
      return client.get('abr/search/abn', {
        searchTerm: searchTerm,
      });
    },
    enabled: !!searchTerm,
  });
};
