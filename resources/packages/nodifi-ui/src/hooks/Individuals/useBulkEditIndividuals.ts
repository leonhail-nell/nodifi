import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface BulkEditRequest {
  individuals: string[];
  addMarketingTags: string[];
  removeMarketingTags: string[];
}

interface BulkEditResponse {
  affected: number;
}

export const useBulkEditIndividuals = () => {
  const queryClient = useQueryClient();

  return useMutation<BulkEditResponse, Error, BulkEditRequest>({
    mutationFn: ({ individuals, addMarketingTags, removeMarketingTags }: BulkEditRequest) =>
      clientApi.post('individuals/bulk/edit', {
        individuals,
        addMarketingTags,
        removeMarketingTags,
      }),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['individuals'] });
      queryClient.invalidateQueries({ queryKey: ['individuals-infinite'] });
    },
  });
};
