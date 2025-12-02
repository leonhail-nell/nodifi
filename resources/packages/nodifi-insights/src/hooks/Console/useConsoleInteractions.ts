import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useConsoleInteractions = () => {
  return useQuery({
    queryKey: ['insights', 'interactions', 'console'],
    queryFn: async () =>
      clientApi.get<App.Insights.Data.Responses.Console.InteractionData[]>(`insights/interactions/console`),
  });
};
