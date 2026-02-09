import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface BulkEditRequest {
  individuals: string[];
  addRoles: string[];
  removeRoles: string[];
}

interface BulkEditResponse {
  affected: number;
}

export const useBulkEditIndividuals = () => {
  const queryClient = useQueryClient();

  return useMutation<BulkEditResponse, Error, BulkEditRequest>({
    mutationFn: ({ individuals, addRoles, removeRoles }: BulkEditRequest) =>
      clientApi.post('individuals/bulk/edit', {
        individuals,
        addRoles,
        removeRoles,
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['individuals'] });
      queryClient.invalidateQueries({ queryKey: ['individuals-infinite'] });
    },
  });
};
