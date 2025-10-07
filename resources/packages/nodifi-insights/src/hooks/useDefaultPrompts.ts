import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useDefaultPrompts = () => {
  return useQuery({
    queryKey: ['insights', 'interactions', 'prompts'],
    queryFn: async () => clientApi.get<App.Insights.Data.Responses.DefaultPromptsData>(`insights/interactions/prompts`),
  });
};
