import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAbnSearch = (searchTerm?: string) => {
  const sanitisedTerm = searchTerm?.replaceAll(' ', '');

  return useQuery<App.Nodifi.Abr.Data.BusinessEntity[]>({
    queryKey: ['abr', 'search', 'abn', sanitisedTerm],
    queryFn: () => {
      return clientApi.get('abr/search/abn', {
        searchTerm: sanitisedTerm,
      });
    },
    enabled: !!sanitisedTerm,
  });
};
