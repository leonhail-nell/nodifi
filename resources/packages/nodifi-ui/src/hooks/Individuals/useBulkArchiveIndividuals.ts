import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface BulkArchiveRequest {
  individuals: string[];
}

interface BulkArchiveResponse {
  affected: number;
}

export const useBulkArchiveIndividuals = () => {
  const queryClient = useQueryClient();

  return useMutation<BulkArchiveResponse, Error, BulkArchiveRequest>({
    mutationFn: ({ individuals }: BulkArchiveRequest) => clientApi.post('individuals/bulk/archive', { individuals }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['individuals'] });
      queryClient.invalidateQueries({ queryKey: ['individuals-infinite'] });
    },
  });
};
