import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface BulkAssignRequest {
  applications: string[];
  ownerUserId: string;
}

interface BulkAssignResponse {
  affected: number;
}

export const useBulkAssignApplications = () => {
  return useMutation<BulkAssignResponse, Error, BulkAssignRequest>({
    mutationFn: ({ applications, ownerUserId }: BulkAssignRequest) =>
      clientApi.post('applications/bulk/assign', {
        applications,
        owner_user_id: ownerUserId,
      }),
  });
};
