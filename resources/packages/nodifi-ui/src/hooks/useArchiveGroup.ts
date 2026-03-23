import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useArchiveGroup = () => {
  return useMutation({
    mutationFn: ({ group, isArchived }: { group: string; isArchived: boolean }) =>
      clientApi.post(`groups/${group}/${isArchived ? 'unarchive' : 'archive'}`),
  });
};
