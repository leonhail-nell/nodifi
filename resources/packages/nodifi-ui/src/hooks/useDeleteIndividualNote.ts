import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useDeleteIndividualNoteRequest = {
  individual?: string;
  note?: string;
};

export const useDeleteIndividualNote = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ individual, note }: useDeleteIndividualNoteRequest) =>
      clientApi.delete(`individuals/${individual}/notes/${note}`),
    onSuccess: (_, { individual }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'notes'] });
    },
  });
};
