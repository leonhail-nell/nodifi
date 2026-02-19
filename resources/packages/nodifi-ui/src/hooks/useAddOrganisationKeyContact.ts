import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useAddOrganisationKeyContactParams = {
  organisation?: string;
  data: {
    individuals?: string[];
  };
};

export const useAddOrganisationKeyContact = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useAddOrganisationKeyContact'],
    mutationFn: ({ organisation, data }: useAddOrganisationKeyContactParams) =>
      clientApi.post(`organisations/${organisation}/home/add-key-contact`, data),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'home'] });
      queryClient.invalidateQueries({ queryKey: ['applicable-key-contacts-infinite', organisation] });
    },
  });
};
