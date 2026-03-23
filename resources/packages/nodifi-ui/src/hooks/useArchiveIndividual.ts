import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useArchiveIndividual = () => {
  return useMutation({
    mutationFn: ({ individualId, isArchived }: { individualId: string; isArchived: boolean }) =>
      clientApi.post(`individuals/${individualId}/${isArchived ? 'unarchive' : 'archive'}`),
  });
};
