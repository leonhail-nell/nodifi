import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useChangeIndividualOwner = () => {
  return useMutation({
    mutationFn: ({ individualId, newOwnerId }: { individualId: string; newOwnerId: string }) =>
      clientApi.post(`individuals/${individualId}/change-owner`, { ownerId: newOwnerId }),
  });
};
