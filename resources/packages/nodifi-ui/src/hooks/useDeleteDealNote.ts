import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useDeleteDealNoteRequest = {
  deal?: string;
  note?: string;
};

export const useDeleteDealNote = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ deal, note }: useDeleteDealNoteRequest) => clientApi.delete(`deals/${deal}/notes/${note}`),
    onSuccess: (_, { deal }) => {
      queryClient.invalidateQueries({ queryKey: ['deals', deal, 'notes'] });
    },
  });
};
