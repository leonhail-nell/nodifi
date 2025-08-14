import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useInteractions = () => {
  return useQuery({
    queryKey: ['insights', 'interactions'],
    queryFn: async () => clientApi.get<App.Insights.Data.Responses.InteractionData[]>(`insights/interactions`),
  });
};
