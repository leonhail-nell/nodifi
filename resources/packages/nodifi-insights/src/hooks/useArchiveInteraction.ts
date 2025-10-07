import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type ArchiveInteractionRequest = {
  interactionId: string;
};

export const useArchiveInteraction = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: async ({ interactionId }: ArchiveInteractionRequest) =>
      clientApi.delete(`insights/interactions/${interactionId}`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['insights', 'interactions'] });
    },
  });
};
