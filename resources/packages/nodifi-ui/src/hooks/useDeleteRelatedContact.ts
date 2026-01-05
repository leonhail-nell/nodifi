import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseDeleteRelatedContactRequest = {
  deal: string;
  relatedContact: string;
};

export const useDeleteRelatedContact = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteRelatedContact'],
    mutationFn: ({ deal, relatedContact }: UseDeleteRelatedContactRequest) =>
      clientApi.delete(`deals/${deal}/related-contacts/${relatedContact}`),
    onSuccess: (_, { deal, relatedContact }) => {
      queryClient.invalidateQueries({ queryKey: ['deals', deal, 'related-contacts', relatedContact] });
    },
  });
};
