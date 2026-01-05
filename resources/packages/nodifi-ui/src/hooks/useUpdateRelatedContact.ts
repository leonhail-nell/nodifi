import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmDealsEnumDealRole } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useUpdateRelatedContactRequest = {
  deal: string;
  relatedContact: string;
  data: {
    dealRoles: TypeOfCrmDealsEnumDealRole[];
  };
};

export const useUpdateRelatedContact = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ deal, relatedContact, data }: useUpdateRelatedContactRequest) =>
      clientApi.patch(`deals/${deal}/related-contacts/${relatedContact}`, data),
    onSuccess: (_, { deal, relatedContact }) => {
      queryClient.invalidateQueries({ queryKey: ['deals', deal, 'related-contacts', relatedContact] });
    },
  });
};
