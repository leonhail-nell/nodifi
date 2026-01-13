import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateOrEditNoteSchemaType } from '../schemas';

type useUpdateIndividualNoteRequest = {
  individual: string;
  note?: string;
  data: CreateOrEditNoteSchemaType;
};

export const useUpdateIndividualNote = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ individual, note, data }: useUpdateIndividualNoteRequest) =>
      clientApi.patch(`individuals/${individual}/notes/${note}`, data),
    onSuccess: (_, { individual }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'notes'] });
    },
  });
};
