import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useConsoleInteraction = (interactionId?: string) => {
  return useQuery({
    queryKey: ['insights', 'interactions', interactionId],
    queryFn: async () =>
      clientApi.get<App.Insights.Data.Responses.Console.InteractionData>(`insights/interactions/${interactionId}`),
    enabled: !!interactionId,
  });
};
