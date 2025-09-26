import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useInteractions = (searchTerm?: string) => {
  return useQuery({
    queryKey: ['insights', 'interactions', searchTerm],
    queryFn: async () =>
      clientApi.get<App.Insights.Data.Responses.InteractionData[]>(`insights/interactions`, {
        filter: searchTerm,
      }),
    keepPreviousData: true,
  });
};
