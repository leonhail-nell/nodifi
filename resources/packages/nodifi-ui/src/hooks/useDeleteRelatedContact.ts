import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type UseDeleteRelatedContactRequest = {
  application: string;
  relatedContact: string;
};

export const useDeleteRelatedContact = () => {
  return useMutation({
    mutationKey: ['useDeleteRelatedContact'],
    mutationFn: ({ application, relatedContact }: UseDeleteRelatedContactRequest) =>
      clientApi.delete(`deals/${application}/related-contacts/${relatedContact}`),
  });
};
