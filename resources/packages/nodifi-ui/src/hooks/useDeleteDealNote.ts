import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

type useDeleteDealNoteRequest = {
  deal?: string;
  note?: string;
};

export const useDeleteDealNote = () => {
  return useMutation({
    mutationFn: ({ deal, note }: useDeleteDealNoteRequest) => clientApi.delete(`deals/${deal}/notes/${note}`),
  });
};
