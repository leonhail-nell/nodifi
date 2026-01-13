import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { CreateOrEditNoteSchemaType } from '../schemas';

type useCreateIndividualNoteParams = {
  individual: string;
  data: CreateOrEditNoteSchemaType;
};

export const useCreateIndividualNote = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ individual, data }: useCreateIndividualNoteParams) =>
      clientApi.post(`individuals/${individual}/notes`, { ...data }),
    onSuccess: (_, { individual }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'notes'] });
    },
  });
};
