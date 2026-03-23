import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface BulkUpdateStatusRequest {
  applications: string[];
  status: string;
  stage: string;
}

interface BulkUpdateStatusResponse {
  affected: number;
}

export const useBulkUpdateApplicationStatus = () => {
  return useMutation<BulkUpdateStatusResponse, Error, BulkUpdateStatusRequest>({
    mutationFn: ({ applications, status, stage }: BulkUpdateStatusRequest) =>
      clientApi.post('applications/bulk/update-status', {
        applications,
        status,
        stage,
      }),
  });
};
