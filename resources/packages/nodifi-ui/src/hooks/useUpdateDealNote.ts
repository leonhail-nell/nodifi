import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateOrEditNoteSchemaType } from '../schemas';

type useUpdateDealNoteRequest = {
  deal: string;
  note?: string;
  data: CreateOrEditNoteSchemaType;
};

export const useUpdateDealNote = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ deal, note, data }: useUpdateDealNoteRequest) =>
      clientApi.patch(`deals/${deal}/notes/${note}`, data),
    onSuccess: (_, { deal }) => {
      queryClient.invalidateQueries({ queryKey: ['deals', deal, 'notes'] });
    },
  });
};
