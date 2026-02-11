import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useChangeIndividualOwner = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ individualId, newOwnerId }: { individualId: string; newOwnerId: string }) =>
      clientApi.post(`individuals/${individualId}/change-owner`, { ownerId: newOwnerId }),
    onSuccess: (_, { individualId }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individualId] });
    },
  });
};
