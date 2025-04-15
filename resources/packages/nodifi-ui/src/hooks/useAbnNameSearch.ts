import { useQuery } from '@tanstack/react-query';
import { FilterType } from '../components';
import { useHttpClientContext } from '../providers';
import { Paginator } from '../types';

export const useAbnNameSearch = (page: number, rowsPerPage: number, searchTerm?: string, filters?: FilterType) => {
  const { client } = useHttpClientContext();

  return useQuery<Paginator<App.Nodifi.Abr.Data.SearchResult>>({
    queryKey: ['abr', 'search', 'name', searchTerm, filters, page, rowsPerPage],
    queryFn: async () => {
      return await client.get('abr/search/name', {
        searchTerm: searchTerm,
        page,
        per_page: rowsPerPage,
        ...filters,
      });
    },
    enabled: !!searchTerm,
  });
};
