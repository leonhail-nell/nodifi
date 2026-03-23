import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type useDeleteIndividualNoteRequest = {
  individual?: string;
  note?: string;
};

export const useDeleteIndividualNote = () => {
  return useMutation({
    mutationFn: ({ individual, note }: useDeleteIndividualNoteRequest) =>
      clientApi.delete(`individuals/${individual}/notes/${note}`),
  });
};
