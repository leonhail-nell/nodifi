import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type useDeleteOrganisationKeyContactRequest = {
  organisation: string;
  data: {
    individualId: string;
  };
};

export const useDeleteOrganisationKeyContact = () => {
  return useMutation({
    mutationKey: ['useDeleteOrganisationKeyContact'],
    mutationFn: ({ organisation, data }: useDeleteOrganisationKeyContactRequest) =>
      clientApi.post(`organisations/${organisation}/home/remove-key-contact`, data),
  });
};
