import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CreateOrEditNoteSchemaType } from '../schemas';

type useCreateIndividualNoteParams = {
  individual: string;
  data: CreateOrEditNoteSchemaType;
};

export const useCreateIndividualNote = () => {
  return useMutation({
    mutationFn: ({ individual, data }: useCreateIndividualNoteParams) =>
      clientApi.post(`individuals/${individual}/notes`, { ...data }),
  });
};
