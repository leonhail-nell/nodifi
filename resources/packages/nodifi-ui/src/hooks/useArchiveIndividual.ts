import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useArchiveIndividual = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ individualId, isArchived }: { individualId: string; isArchived: boolean }) =>
      clientApi.post(`individuals/${individualId}/${isArchived ? 'unarchive' : 'archive'}`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['individuals'] });
    },
  });
};
