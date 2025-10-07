import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useInteraction = (interactionId?: string) => {
  return useQuery({
    queryKey: ['insights', 'interactions', interactionId],
    queryFn: async () =>
      clientApi.get<App.Insights.Data.Responses.InteractionData>(`insights/interactions/${interactionId}`),
    enabled: !!interactionId,
  });
};
