import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface BulkArchiveRequest {
  organisations: string[];
}

interface BulkArchiveResponse {
  affected: number;
}

export const useBulkArchiveOrganisations = () => {
  const queryClient = useQueryClient();

  return useMutation<BulkArchiveResponse, Error, BulkArchiveRequest>({
    mutationFn: ({ organisations }: BulkArchiveRequest) =>
      clientApi.post('organisations/bulk/archive', { organisations }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['organisations'] });
      queryClient.invalidateQueries({ queryKey: ['organisations-infinite'] });
    },
  });
};
