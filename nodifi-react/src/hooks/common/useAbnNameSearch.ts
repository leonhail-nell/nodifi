import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useAbnNameSearch = (searchTerm?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Nodifi.Abr.Data.SearchResult[]>({
    queryKey: ['searchName', searchTerm],
    queryFn: async () => {
      return await client.get('abr/search/name', {
        searchTerm: searchTerm,
      });
    },
    enabled: !!searchTerm,
  });
};
