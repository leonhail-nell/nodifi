import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type useDeleteOrganisationNoteRequest = {
  organisation?: string;
  note?: string;
};

export const useDeleteOrganisationNote = () => {
  return useMutation({
    mutationFn: ({ organisation, note }: useDeleteOrganisationNoteRequest) =>
      clientApi.delete(`organisations/${organisation}/notes/${note}`),
  });
};
