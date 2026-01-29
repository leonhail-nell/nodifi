import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface BulkAssignRequest {
  applications: string[];
  ownerUserId: string;
}

interface BulkAssignResponse {
  assigned: number;
  total: number;
}

export const useBulkAssignApplications = () => {
  const queryClient = useQueryClient();

  return useMutation<BulkAssignResponse, Error, BulkAssignRequest>({
    mutationFn: ({ applications, ownerUserId }: BulkAssignRequest) =>
      clientApi.post('applications/bulk/assign', {
        applications,
        owner_user_id: ownerUserId,
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['applications'] });
      queryClient.invalidateQueries({ queryKey: ['applications-infinite'] });
    },
  });
};
