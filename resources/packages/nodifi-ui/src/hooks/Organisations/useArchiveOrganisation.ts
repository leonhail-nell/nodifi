import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useArchiveOrganisation = () => {
  return useMutation({
    mutationFn: ({ organisationId, isArchived }: { organisationId: string; isArchived: boolean }) =>
      clientApi.post(`organisations/${organisationId}/${isArchived ? 'unarchive' : 'archive'}`),
  });
};
