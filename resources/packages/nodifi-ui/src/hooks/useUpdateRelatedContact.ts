import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmDealsEnumDealRole } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useUpdateRelatedContactRequest = {
  application: string;
  relatedContact: string;
  data: {
    dealRoles: TypeOfCrmDealsEnumDealRole[];
  };
};

export const useUpdateRelatedContact = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, relatedContact, data }: useUpdateRelatedContactRequest) =>
      clientApi.patch(`deals/${application}/related-contacts/${relatedContact}`, data),
    onSuccess: (_, { application, relatedContact }) => {
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'related-contacts', relatedContact] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'enquiry-summary'] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'opportunity-summary'] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'deal-summary'] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'related-contacts', 'search'] });
    },
  });
};
