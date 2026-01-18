import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useDeleteOrganisationKeyContactRequest = {
  organisation: string;
  data: {
    individualId: string;
  };
};

export const useDeleteOrganisationKeyContact = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteOrganisationKeyContact'],
    mutationFn: ({ organisation, data }: useDeleteOrganisationKeyContactRequest) =>
      clientApi.post(`organisations/${organisation}/home/remove-key-contact`, data),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'home'] });
    },
  });
};
