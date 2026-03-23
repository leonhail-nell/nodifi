import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface BulkEditRequest {
  organisations: string[];
  addRoles: string[];
  removeRoles: string[];
}

interface BulkEditResponse {
  affected: number;
}

export const useBulkEditOrganisations = () => {
  return useMutation<BulkEditResponse, Error, BulkEditRequest>({
    mutationFn: ({ organisations, addRoles, removeRoles }: BulkEditRequest) =>
      clientApi.post('organisations/bulk/edit', {
        organisations,
        addRoles,
        removeRoles,
      }),
  });
};
