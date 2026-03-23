import { clientApi } from '@nodifi/client-api';
import { TypeOfCrmDealsEnumDealRole } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';

type useUpdateRelatedContactRequest = {
  application: string;
  relatedContact: string;
  data: {
    dealRoles: TypeOfCrmDealsEnumDealRole[];
  };
};

export const useUpdateRelatedContact = () => {
  return useMutation({
    mutationFn: ({ application, relatedContact, data }: useUpdateRelatedContactRequest) =>
      clientApi.patch(`deals/${application}/related-contacts/${relatedContact}`, data),
  });
};
