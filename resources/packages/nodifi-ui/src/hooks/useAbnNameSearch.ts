import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { FilterType } from '../components';
import { Paginator } from '../types';

export const useAbnNameSearch = (page: number, rowsPerPage: number, searchTerm?: string, filters?: FilterType) => {
  return useQuery<Paginator<App.Nodifi.Abr.Data.SearchResult>>({
    queryKey: ['abr', 'search', 'name', searchTerm, filters, page, rowsPerPage],
    queryFn: async () => {
      return await clientApi.get('abr/search/name', {
        searchTerm: searchTerm,
        page,
        per_page: rowsPerPage,
        ...filters,
      });
    },
    enabled: !!searchTerm,
  });
};
