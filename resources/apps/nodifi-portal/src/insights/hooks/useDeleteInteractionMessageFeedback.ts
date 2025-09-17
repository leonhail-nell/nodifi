import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type DeleteInteractionMessageFeedbackRequest = {
  interactionMessageId: string;
};

export const useDeleteInteractionMessageFeedback = () => {
  return useMutation({
    mutationFn: async ({ interactionMessageId }: DeleteInteractionMessageFeedbackRequest) =>
      clientApi.delete<App.Insights.Data.Responses.InteractionMessageFeedbackData>(
        `insights/interactions/message/${interactionMessageId}/feedback`
      ),
  });
};
