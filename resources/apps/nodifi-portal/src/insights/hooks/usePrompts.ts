import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const usePrompts = () => {
  return useQuery({
    queryKey: ['insights', 'interactions', 'prompts'],
    queryFn: async () =>
      clientApi.get<App.Insights.Data.Responses.InteractionPromptData[]>(
        'insights/interactions/prompts?insight=KnowledgeBase'
      ),
  });
};
