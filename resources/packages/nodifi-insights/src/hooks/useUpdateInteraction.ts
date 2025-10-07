import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UpdateInteractionRequest = {
  interaction: string;
  pinned?: boolean;
  title?: string;
};

export const useUpdateInteraction = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: async (data: UpdateInteractionRequest) =>
      clientApi.patch<App.Insights.Data.Responses.InteractionData>(`insights/interactions/${data.interaction}`, data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['insights', 'interactions'] });
    },
  });
};
