import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface BulkArchiveRequest {
  organisations: string[];
}

interface BulkArchiveResponse {
  affected: number;
}

export const useBulkArchiveOrganisations = () => {
  return useMutation<BulkArchiveResponse, Error, BulkArchiveRequest>({
    mutationFn: ({ organisations }: BulkArchiveRequest) =>
      clientApi.post('organisations/bulk/archive', { organisations }),
  });
};
