import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type CreateInteractionRequest = {
  insight: string;
  llmModel: string;
  knowledgeBase: string;
  systemRole: string;
  taskPrompt: string;
};

export const useCreateInteraction = () => {
  return useMutation({
    mutationFn: async (data: CreateInteractionRequest) =>
      clientApi.post<App.Insights.Data.Responses.InteractionData>('insights/interactions', data),
  });
};
