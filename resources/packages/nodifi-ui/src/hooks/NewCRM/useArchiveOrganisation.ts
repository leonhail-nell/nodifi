import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useArchiveOrganisation = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ organisationId, isArchived }: { organisationId: string; isArchived: boolean }) =>
      clientApi.post(`organisations/${organisationId}/${isArchived ? 'unarchive' : 'archive'}`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['organisations'] });
    },
  });
};
