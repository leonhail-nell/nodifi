import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type ArchiveInteractionRequest = {
  interactionId: string;
};

export const useArchiveInteraction = () => {
  return useMutation({
    mutationFn: async ({ interactionId }: ArchiveInteractionRequest) =>
      clientApi.delete(`insights/interactions/${interactionId}`),
  });
};
