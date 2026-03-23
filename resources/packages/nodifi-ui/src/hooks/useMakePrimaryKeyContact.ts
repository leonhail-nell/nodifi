import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type useMakePrimaryKeyContactRequest = {
  organisation: string;
  data: {
    individualId: string;
  };
};

export const useMakePrimaryKeyContact = () => {
  return useMutation({
    mutationKey: ['useMakePrimaryKeyContact'],
    mutationFn: ({ organisation, data }: useMakePrimaryKeyContactRequest) =>
      clientApi.post(`organisations/${organisation}/home/make-key-contact-primary`, data),
  });
};
