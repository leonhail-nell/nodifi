import { clientApi } from '@nodifi/client-api';
import { TypeOfInsightsEnumsFeedbackRating } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';

type UpdateInteractionMessageFeedbackRequest = {
  interactionMessageId: string;
  rating?: TypeOfInsightsEnumsFeedbackRating;
  comment?: string;
};

export const useUpdateInteractionMessageFeedback = () => {
  return useMutation({
    mutationFn: async (data: UpdateInteractionMessageFeedbackRequest) =>
      clientApi.put<App.Insights.Data.Responses.InteractionMessageFeedbackData>(
        `insights/interactions/message/${data.interactionMessageId}/feedback`,
        data
      ),
  });
};
