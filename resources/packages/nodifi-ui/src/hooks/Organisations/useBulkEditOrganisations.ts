import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface BulkEditRequest {
  organisations: string[];
  addRoles: string[];
  removeRoles: string[];
}

interface BulkEditResponse {
  affected: number;
}

export const useBulkEditOrganisations = () => {
  const queryClient = useQueryClient();

  return useMutation<BulkEditResponse, Error, BulkEditRequest>({
    mutationFn: ({ organisations, addRoles, removeRoles }: BulkEditRequest) =>
      clientApi.post('organisations/bulk/edit', {
        organisations,
        addRoles,
        removeRoles,
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['organisations'] });
      queryClient.invalidateQueries({ queryKey: ['organisations-infinite'] });
    },
  });
};
