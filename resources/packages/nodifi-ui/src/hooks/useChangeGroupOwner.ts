import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useChangeGroupOwner = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ collectionId, newOwnerId }: { collectionId: string; newOwnerId: string }) =>
      clientApi.post(`groups/${collectionId}/change-owner`, { ownerId: newOwnerId }),
    onSuccess: (_, { collectionId }) => {
      queryClient.invalidateQueries({ queryKey: ['groups', collectionId] });
    },
  });
};
