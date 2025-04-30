import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAbnSearch = (searchTerm?: string) => {
  return useQuery<App.Nodifi.Abr.Data.BusinessEntity[]>({
    queryKey: ['abr', 'search', 'abn', searchTerm],
    queryFn: () => {
      return clientApi.get('abr/search/abn', {
        searchTerm: searchTerm,
      });
    },
    enabled: !!searchTerm,
  });
};
