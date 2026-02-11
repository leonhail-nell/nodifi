import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useChangeOrganisationOwner = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ organisationId, newOwnerId }: { organisationId: string; newOwnerId: string }) =>
      clientApi.post(`organisations/${organisationId}/change-owner`, { ownerId: newOwnerId }),
    onSuccess: (_, { organisationId }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisationId] });
    },
  });
};
