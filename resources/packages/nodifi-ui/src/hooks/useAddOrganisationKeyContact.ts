import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type useAddOrganisationKeyContactParams = {
  organisation?: string;
  data: {
    individuals?: string[];
  };
};

export const useAddOrganisationKeyContact = () => {
  return useMutation({
    mutationKey: ['useAddOrganisationKeyContact'],
    mutationFn: ({ organisation, data }: useAddOrganisationKeyContactParams) =>
      clientApi.post(`organisations/${organisation}/home/add-key-contact`, data),
  });
};
