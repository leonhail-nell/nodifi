import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface BulkUpdateStatusRequest {
  applications: string[];
  status: string;
  stage: string;
}

interface BulkUpdateStatusResponse {
  affected: number;
}

export const useBulkUpdateApplicationStatus = () => {
  const queryClient = useQueryClient();

  return useMutation<BulkUpdateStatusResponse, Error, BulkUpdateStatusRequest>({
    mutationFn: ({ applications, status, stage }: BulkUpdateStatusRequest) =>
      clientApi.post('applications/bulk/update-status', {
        applications,
        status,
        stage,
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['applications'] });
      queryClient.invalidateQueries({ queryKey: ['applications-infinite'] });
    },
  });
};
