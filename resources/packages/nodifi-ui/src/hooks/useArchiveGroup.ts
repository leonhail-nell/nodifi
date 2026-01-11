import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useArchiveGroup = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ group, isArchived }: { group: string; isArchived: boolean }) =>
      clientApi.post(`groups/${group}/${isArchived ? 'unarchive' : 'archive'}`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['groups'] });
    },
  });
};
