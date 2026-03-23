import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useChangeOrganisationOwner = () => {
  return useMutation({
    mutationFn: ({ organisationId, newOwnerId }: { organisationId: string; newOwnerId: string }) =>
      clientApi.post(`organisations/${organisationId}/change-owner`, { ownerId: newOwnerId }),
  });
};
