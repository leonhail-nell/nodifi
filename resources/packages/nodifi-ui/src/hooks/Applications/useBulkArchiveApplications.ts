import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface BulkArchiveRequest {
  applications: string[];
}

interface BulkArchiveResponse {
  archived: number;
  total: number;
}

export const useBulkArchiveApplications = () => {
  const queryClient = useQueryClient();

  return useMutation<BulkArchiveResponse, Error, BulkArchiveRequest>({
    mutationFn: ({ applications }: BulkArchiveRequest) => clientApi.post('applications/bulk/archive', { applications }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['applications'] });
      queryClient.invalidateQueries({ queryKey: ['applications-infinite'] });
    },
  });
};
