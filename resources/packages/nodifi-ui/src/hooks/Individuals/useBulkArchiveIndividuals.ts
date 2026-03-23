import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface BulkArchiveRequest {
  individuals: string[];
}

interface BulkArchiveResponse {
  affected: number;
}

export const useBulkArchiveIndividuals = () => {
  return useMutation<BulkArchiveResponse, Error, BulkArchiveRequest>({
    mutationFn: ({ individuals }: BulkArchiveRequest) => clientApi.post('individuals/bulk/archive', { individuals }),
  });
};
