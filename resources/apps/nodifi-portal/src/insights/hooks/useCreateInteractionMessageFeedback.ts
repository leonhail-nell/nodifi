import { clientApi } from '@nodifi/client-api';
import { TypeOfInsightsEnumsFeedbackRating } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';

type CreateInteractionMessageFeedbackRequest = {
  interactionMessageId: string;
  rating: TypeOfInsightsEnumsFeedbackRating;
  comment?: string;
};

export const useCreateInteractionMessageFeedback = () => {
  return useMutation({
    mutationFn: async (data: CreateInteractionMessageFeedbackRequest) => {
      return clientApi.post<App.Insights.Data.Responses.InteractionMessageFeedbackData>(
        `insights/interactions/message/${data.interactionMessageId}/feedback`,
        data
      );
    },
  });
};
