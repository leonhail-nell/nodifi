import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type UpdateInteractionRequest = {
  interaction: string;
  pinned?: boolean;
  title?: string;
};

export const useUpdateInteraction = () => {
  return useMutation({
    mutationFn: async (data: UpdateInteractionRequest) =>
      clientApi.patch<App.Insights.Data.Responses.InteractionData>(`insights/interactions/${data.interaction}`, data),
  });
};
