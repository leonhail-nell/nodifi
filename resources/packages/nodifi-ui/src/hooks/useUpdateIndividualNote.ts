import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { CreateOrEditNoteSchemaType } from '../schemas';

type useUpdateIndividualNoteRequest = {
  individual: string;
  note?: string;
  data: CreateOrEditNoteSchemaType;
};

export const useUpdateIndividualNote = () => {
  return useMutation({
    mutationFn: ({ individual, note, data }: useUpdateIndividualNoteRequest) =>
      clientApi.patch(`individuals/${individual}/notes/${note}`, data),
  });
};
