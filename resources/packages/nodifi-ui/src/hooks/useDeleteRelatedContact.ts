import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type UseDeleteRelatedContactRequest = {
  application: string;
  relatedContact: string;
};

export const useDeleteRelatedContact = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteRelatedContact'],
    mutationFn: ({ application, relatedContact }: UseDeleteRelatedContactRequest) =>
      clientApi.delete(`deals/${application}/related-contacts/${relatedContact}`),
    onSuccess: (_, { application, relatedContact }) => {
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'related-contacts', relatedContact] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'enquiry-summary'] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'opportunity-summary'] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'deal-summary'] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'related-contacts', 'search'] });
    },
  });
};
