import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useChangeGroupOwner = () => {
  return useMutation({
    mutationFn: ({ collectionId, newOwnerId }: { collectionId: string; newOwnerId: string }) =>
      clientApi.post(`groups/${collectionId}/change-owner`, { ownerId: newOwnerId }),
  });
};
