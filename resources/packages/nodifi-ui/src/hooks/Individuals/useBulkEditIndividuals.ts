import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface BulkEditRequest {
  individuals: string[];
  addMarketingTags: string[];
  removeMarketingTags: string[];
}

interface BulkEditResponse {
  affected: number;
}

export const useBulkEditIndividuals = () => {
  return useMutation<BulkEditResponse, Error, BulkEditRequest>({
    mutationFn: ({ individuals, addMarketingTags, removeMarketingTags }: BulkEditRequest) =>
      clientApi.post('individuals/bulk/edit', {
        individuals,
        addMarketingTags,
        removeMarketingTags,
      }),
  });
};
