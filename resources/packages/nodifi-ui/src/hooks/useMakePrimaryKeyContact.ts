import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useMakePrimaryKeyContactRequest = {
  organisation: string;
  data: {
    individualId: string;
  };
};

export const useMakePrimaryKeyContact = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useMakePrimaryKeyContact'],
    mutationFn: ({ organisation, data }: useMakePrimaryKeyContactRequest) =>
      clientApi.post(`organisations/${organisation}/home/make-key-contact-primary`, data),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'home'] });
    },
  });
};
