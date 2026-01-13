import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useDeleteOrganisationNoteRequest = {
  organisation?: string;
  note?: string;
};

export const useDeleteOrganisationNote = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ organisation, note }: useDeleteOrganisationNoteRequest) =>
      clientApi.delete(`organisations/${organisation}/notes/${note}`),
    onSuccess: (_, { organisation }) => {
      queryClient.invalidateQueries({ queryKey: ['organisations', organisation, 'notes'] });
    },
  });
};
